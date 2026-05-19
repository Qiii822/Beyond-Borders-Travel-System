<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * BookingService
 *
 * Central service for creating all booking types. Each method wraps its
 * persistence work in a database transaction so a failure at any step
 * rolls back the entire set — no orphaned parent records, no half-written
 * child rows.
 *
 * Returns the integer booking ID on success, or throws a RuntimeException
 * with a user-facing message on failure. Controllers are responsible for
 * catching RuntimeException and setting Flash errors.
 *
 * Usage:
 *   $service = new BookingService();
 *   $bookingId = $service->createFlightBooking($formData, $selection, $passengers, $userId);
 */
class BookingService
{
    use LocatorAwareTrait;

    /**
     * Return a minimal package summary array suitable for passing to
     * PaymentComponent::createPackageCheckoutSession().
     *
     * @param int $packageId
     * @return array{id: int, name: string, base_price: float}
     * @throws \RuntimeException If the package is not found.
     */
    public function getPackageSummary(int $packageId): array
    {
        $package = $this->fetchTable('Packages')
            ->find()
            ->select(['id', 'name', 'base_price'])
            ->where(['Packages.id' => $packageId])
            ->first();

        if (!$package) {
            throw new \RuntimeException('Package not found. Please start again.');
        }

        return [
            'id'         => $package->id,
            'name'       => $package->name,
            'base_price' => (float)$package->base_price,
        ];
    }

    // =========================================================================
    // Public API
    // =========================================================================

    /**
     * Create a flight booking (parent Booking + BookingPassengers +
     * FlightBooking + FlightBookingFlights) inside a single transaction.
     *
     * @param array      $formData   Validated form data from the information form.
     * @param array      $selection  FlightSelection array from the session.
     * @param array      $passengers Built passenger list from PassengerService::buildList().
     * @param int|null   $userId     Authenticated user ID, or null for guest.
     * @return int The new parent Booking ID.
     * @throws \RuntimeException On any persistence failure.
     */
    public function createFlightBooking(array $formData, array $selection, array $passengers, ?int $userId): int
    {
        $bookingsTable = $this->fetchTable('Bookings');

        $booking = $bookingsTable->newEntity([
            'user_id'    => $userId,
            'first_name' => $formData['first_name'],
            'last_name'  => $formData['last_name'],
            'email'      => $formData['email'],
            'phone'      => $formData['phone'] ?? null,
            'status'     => 'unpaid',
            'date'       => date('Y-m-d H:i:s'),
        ]);

        $bookingId = null;

        $bookingsTable->getConnection()->transactional(
            function () use ($bookingsTable, $booking, $formData, $selection, $passengers, &$bookingId) {

                // 1. Parent booking record
                if (!$bookingsTable->save($booking)) {
                    throw new \RuntimeException('Unable to save booking. Please try again.');
                }

                // 2. Passengers
                $this->_savePassengers($booking->id, $passengers);

                // 3. FlightBookings child record
                $flightBookingsTable = $this->fetchTable('FlightBookings');
                $flightBooking       = $flightBookingsTable->newEntity([
                    'booking_id'           => $booking->id,
                    'cabin_type'           => $selection['seat_type'] ?? 'economy',
                    'trip_type'            => $selection['trip_type'],
                    'number_of_passengers' => (int)$selection['passengers'],
                    'special_requests'     => $formData['special_requests'] ?? null,
                ]);

                if (!$flightBookingsTable->save($flightBooking)) {
                    throw new \RuntimeException('Unable to save flight booking. Please try again.');
                }

                // 4. Denormalised FlightBookingFlights rows
                $this->_saveFlightDetails($flightBooking->id, $selection);

                $bookingId = $booking->id;
            }
        );

        return (int)$bookingId;
    }

    /**
     * Create a hotel booking (parent Booking + HotelBooking) inside a
     * single transaction.
     *
     * @param array    $formData  Validated form data from the information form.
     * @param array    $selection HotelSelection array from the session.
     * @param int|null $userId    Authenticated user ID, or null for guest.
     * @return int The new parent Booking ID.
     * @throws \RuntimeException On any persistence failure.
     */
    public function createHotelBooking(array $formData, array $selection, ?int $userId): int
    {
        $bookingsTable = $this->fetchTable('Bookings');

        $booking = $bookingsTable->newEntity([
            'user_id'          => $userId,
            'first_name'       => $formData['first_name'],
            'last_name'        => $formData['last_name'],
            'email'            => $formData['email'],
            'phone'            => $formData['phone'] ?? null,
            'special_requests' => $formData['special_requests'] ?? null,
            'status'           => 'unpaid',
            'date'             => date('Y-m-d H:i:s'),
        ]);

        $bookingId = null;

        $bookingsTable->getConnection()->transactional(
            function () use ($bookingsTable, $booking, $formData, $selection, &$bookingId) {

                // 1. Parent booking record
                if (!$bookingsTable->save($booking)) {
                    throw new \RuntimeException('The booking could not be submitted. Please try again.');
                }

                // 2. HotelBookings child record
                $hotelBookingsTable = $this->fetchTable('HotelBookings');
                $hotelBooking       = $hotelBookingsTable->newEntity([
                    'booking_id'       => $booking->id,
                    'hotel_id'         => $selection['hotel_id'],
                    'check_in_date'    => $selection['check_in_date'],
                    'check_out_date'   => $selection['check_out_date'],
                    'number_of_guests' => $formData['number_of_guests'] ?? 1,
                    'room_type'        => $formData['room_type'] ?? null,
                    'special_requests' => $formData['special_requests'] ?? null,
                ]);

                if (!$hotelBookingsTable->save($hotelBooking)) {
                    throw new \RuntimeException('The hotel booking could not be submitted. Please try again.');
                }

                $bookingId = $booking->id;
            }
        );

        return (int)$bookingId;
    }

    /**
     * Create a package booking (parent Booking + PackageBooking) inside a
     * single transaction. Check-in/check-out dates are derived automatically
     * from the earliest departure and latest arrival among the package flights.
     *
     * @param array    $formData  Validated form data from the information form.
     * @param array    $selection PackageSelection array from the session (must contain package_id).
     * @param int|null $userId    Authenticated user ID, or null for guest.
     * @return int The new parent Booking ID.
     * @throws \RuntimeException On any persistence failure (including package not found).
     */
    public function createPackageBooking(array $formData, array $selection, ?int $userId): int
    {
        $packagesTable = $this->fetchTable('Packages');

        $package = $packagesTable->find()
            ->contain([
                'PackageFlights' => ['Flights'],
                'PackageHotels'  => ['Hotels'],
                'PackageItems'   => ['Items'],
            ])
            ->where(['Packages.id' => $selection['package_id']])
            ->first();

        if (!$package) {
            throw new \RuntimeException('Package not found. Please start again.');
        }

        [$checkInDate, $checkOutDate] = $this->_derivePackageDates($package);

        $bookingsTable = $this->fetchTable('Bookings');

        $booking               = $bookingsTable->newEmptyEntity();
        $booking->user_id      = $userId;
        $booking->first_name   = $formData['first_name'] ?? '';
        $booking->last_name    = $formData['last_name'] ?? '';
        $booking->email        = $formData['email'] ?? '';
        $booking->phone        = $formData['phone'] ?? '';
        $booking->status       = 'unpaid';
        $booking->date         = date('Y-m-d H:i:s');
        $booking->special_requests = $formData['special_requests'] ?? null;

        $bookingId = null;

        $bookingsTable->getConnection()->transactional(
            function () use ($bookingsTable, $booking, $package, $formData, $checkInDate, $checkOutDate, &$bookingId) {

                // 1. Parent booking record
                if (!$bookingsTable->save($booking)) {
                    throw new \RuntimeException('Failed to create booking. Please try again.');
                }

                // 2. PackageBookings child record
                $packageBookingsTable = $this->fetchTable('PackageBookings');
                $packageBooking       = $packageBookingsTable->newEmptyEntity();

                $packageBooking->booking_id           = $booking->id;
                $packageBooking->package_id           = $package->id;
                $packageBooking->check_in_date        = $checkInDate ?? date('Y-m-d');
                $packageBooking->check_out_date       = $checkOutDate ?? date('Y-m-d');
                $packageBooking->number_of_passengers = (int)($formData['passengers'] ?? 1);
                $packageBooking->price                = (float)$package->base_price;

                if (!$packageBookingsTable->save($packageBooking)) {
                    throw new \RuntimeException('Failed to create package booking. Please try again.');
                }

                $bookingId = $booking->id;
            }
        );

        return (int)$bookingId;
    }

    // =========================================================================
    // Private helpers
    // =========================================================================

    /**
     * Save BookingPassengers rows for a booking.
     *
     * Skips rows where both first_name and last_name are empty.
     * Throws RuntimeException on any validation failure so the caller's
     * transaction rolls back cleanly.
     *
     * @param int   $bookingId  Parent booking ID.
     * @param array $passengers Passenger list built by PassengerService::buildList().
     * @throws \RuntimeException On validation failure.
     */
    private function _savePassengers(int $bookingId, array $passengers): void
    {
        $passengersTable = $this->fetchTable('BookingPassengers');

        foreach ($passengers as $index => $p) {
            if (empty($p['first_name']) && empty($p['last_name'])) {
                continue;
            }

            $passenger = $passengersTable->newEntity([
                'booking_id'    => $bookingId,
                'first_name'    => $p['first_name'],
                'last_name'     => $p['last_name'],
                'date_of_birth' => $p['date_of_birth'] ?? null,
                'gender'        => $p['gender'] ?? null,
            ]);

            if (!$passengersTable->save($passenger)) {
                $errors    = $passenger->getErrors();
                $formatted = $this->_formatValidationErrors($errors);
                throw new \RuntimeException('Passenger ' . ($index + 1) . ': ' . $formatted);
            }
        }
    }

    /**
     * Save FlightBookingFlights rows (denormalised flight snapshot) for a
     * FlightBooking record. Silently returns if the outbound flight ID is
     * not found (e.g. flight deleted after selection).
     *
     * @param int   $flightBookingId The FlightBookings record ID.
     * @param array $selection       FlightSelection array from the session.
     */
    private function _saveFlightDetails(int $flightBookingId, array $selection): void
    {
        $flightBookingFlightsTable = $this->fetchTable('FlightBookingFlights');
        $flightsTable              = $this->fetchTable('Flights');

        $outbound = $flightsTable->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->where(['Flights.id' => $selection['selected_outbound_id']])
            ->first();

        if (!$outbound) {
            return;
        }

        $entity = $flightBookingFlightsTable->newEntity([
            'booking_id'                 => $flightBookingId,
            'outbound_flight_id'         => $outbound->id,
            'outbound_airline_name'      => $outbound->airline->name,
            'outbound_departure_airport' => $outbound->departure_airport->code,
            'outbound_arrival_airport'   => $outbound->arrival_airport->code,
            'outbound_departure_time'    => $outbound->departure_time,
            'outbound_arrival_time'      => $outbound->arrival_time,
            'outbound_price'             => $outbound->price,
        ]);

        if (($selection['trip_type'] ?? null) === 'return' && !empty($selection['selected_return_id'])) {
            $return = $flightsTable->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where(['Flights.id' => $selection['selected_return_id']])
                ->first();

            if ($return) {
                $entity->return_flight_id         = $return->id;
                $entity->return_airline_name      = $return->airline->name;
                $entity->return_departure_airport = $return->departure_airport->code;
                $entity->return_arrival_airport   = $return->arrival_airport->code;
                $entity->return_departure_time    = $return->departure_time;
                $entity->return_arrival_time      = $return->arrival_time;
                $entity->return_price             = $return->price;
            }
        }

        $flightBookingFlightsTable->save($entity);
    }

    /**
     * Derive check-in / check-out dates from the package's flight schedule.
     *
     * Check-in  = earliest departure time among all package flights.
     * Check-out = latest arrival time among all package flights.
     *
     * Returns [null, null] if the package has no flights.
     *
     * @param \App\Model\Entity\Package $package
     * @return array{0: string|null, 1: string|null}
     */
    private function _derivePackageDates(object $package): array
    {
        $checkInDate  = null;
        $checkOutDate = null;

        if (empty($package->package_flights)) {
            return [$checkInDate, $checkOutDate];
        }

        $departureTimes = [];
        $arrivalTimes   = [];

        foreach ($package->package_flights as $pf) {
            if ($pf->flight && $pf->flight->departure_time) {
                $departureTimes[] = $pf->flight->departure_time;
            }
            if ($pf->flight && $pf->flight->arrival_time) {
                $arrivalTimes[] = $pf->flight->arrival_time;
            }
        }

        if (!empty($departureTimes)) {
            usort($departureTimes, fn($a, $b) => $a <=> $b);
            $checkInDate = $departureTimes[0]->format('Y-m-d');
        }

        if (!empty($arrivalTimes)) {
            usort($arrivalTimes, fn($a, $b) => $a <=> $b);
            $checkOutDate = $arrivalTimes[count($arrivalTimes) - 1]->format('Y-m-d');
        }

        return [$checkInDate, $checkOutDate];
    }

    /**
     * Format CakePHP entity validation errors into a human-readable string.
     *
     * @param array $errors Entity::getErrors() output.
     * @return string
     */
    private function _formatValidationErrors(array $errors): string
    {
        $messages = [];
        foreach ($errors as $field => $fieldErrors) {
            $label      = ucfirst(str_replace('_', ' ', $field));
            $firstError = reset($fieldErrors);
            $messages[] = "{$label}: {$firstError}";
        }
        return implode(', ', $messages);
    }
}