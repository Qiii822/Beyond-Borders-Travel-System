<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * FlightBookings Controller
 *
 * After the unified-bookings refactor, flight-booking submissions create:
 *   1. A parent `bookings` record (contact info, status, passengers)
 *   2. A child `flight_bookings` record (cabin type, trip type, pax count)
 *   3. A `flight_booking_flights` snapshot record
 *   4. `booking_passengers` records (now linked to bookings.id)
 *
 * @property \App\Model\Table\FlightBookingsTable $FlightBookings
 */
class FlightBookingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Turnstile');

        $this->Authentication->addUnauthenticatedActions(['add']);
    }

    /**
     * Index — deprecated. Redirect to Bookings index.
     */
    public function index()
    {
        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Manage — deprecated. Redirect to Bookings manage.
     */
    public function manage($id = null)
    {
        $this->requireAdmin();
        if ($id) {
            $flightBooking = $this->FlightBookings->get($id, ['contain' => ['Bookings']]);
            return $this->redirect(['controller' => 'Bookings', 'action' => 'manage', $flightBooking->booking->id]);
        }
        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Update status — admin only.
     */
    public function updateStatus($id = null, $status = null)
    {
        $this->requireAdmin();

        if (!in_array($status, ['pending', 'reviewing', 'booked', 'rejected'], true)) {
            $this->Flash->error(__('Invalid status.'));
            return $this->redirect(['action' => 'index']);
        }

        $flightBooking = $this->FlightBookings->get($id, ['contain' => ['Bookings']]);
        $bookingsTable = $this->fetchTable('Bookings');

        $flightBooking->booking->status = $status;

        if ($bookingsTable->save($flightBooking->booking)) {
            $this->Flash->success(__('Flight booking status has been updated.'));
        } else {
            $this->Flash->error(__('The status could not be updated. Please try again.'));
        }

        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Delete — admin only.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->requireAdmin();

        // Deleting the parent booking cascades to flight_bookings, passengers, etc.
        $flightBooking = $this->FlightBookings->get($id, ['contain' => ['Bookings']]);
        $bookingsTable = $this->fetchTable('Bookings');

        if ($bookingsTable->delete($flightBooking->booking)) {
            $this->Flash->success(__('The flight booking has been deleted.'));
        } else {
            $this->Flash->error(__('The flight booking could not be deleted. Please try again.'));
        }

        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Handles flight booking submission from session-stored flight selection.
     *
     * Flow:
     *   1. Read flight selection from session
     *   2. Build passenger list from POST
     *   3. Validate phone, passengers, CAPTCHA
     *   4. Persist parent booking → flight_booking → flights snapshot → passengers
     *   5. Clear session and redirect to the unified Booking view
     */
    public function submitFromSession()
    {
        $this->request->allowMethod(['post']);

        $session        = $this->request->getSession();
        $flightSelection = $session->read('FlightSelection');
        $hotelSelection  = $session->read('HotelSelection');

        // If session data is missing, try to restore from hidden form fields
        if (empty($flightSelection) && $this->request->getData('_flightSelection')) {
            $flightSelection = json_decode($this->request->getData('_flightSelection'), true);
            $session->write('FlightSelection', $flightSelection);
        }
        if (empty($hotelSelection) && $this->request->getData('_hotelSelection')) {
            $hotelSelection = json_decode($this->request->getData('_hotelSelection'), true);
            $session->write('HotelSelection', $hotelSelection);
        }

        if (empty($flightSelection)) {
            $this->Flash->error('Flight selection not found. Please start again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $data       = $this->request->getData();
        $passengers = $this->buildPassengerList($data, (int)($flightSelection['passengers'] ?? 1));

        if ($error = $this->validatePhone($data['phone'] ?? '')) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        if ($error = $this->validatePassengers($passengers, (int)($flightSelection['passengers'] ?? 1))) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        if (!$this->validateTurnstile($data['cf-turnstile-response'] ?? null)) {
            $this->Flash->error('CAPTCHA failed. Please try again.');
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $bookingId = $this->persistBooking($data, $flightSelection, $hotelSelection, $passengers);

        if ($bookingId === null) {
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $session->delete('FlightSelection');
        if (!empty($hotelSelection)) {
            $session->delete('HotelSelection');
        }

        return $this->redirect(['controller' => 'Bookings', 'action' => 'confirmation', $bookingId]);
    }

    private function validatePhone(string $phone): ?string
    {
        $phone = trim($phone);

        if (empty($phone)) {
            return 'Lead traveller: phone number is required.';
        }

        $clean = preg_replace('/\s+/', '', $phone);

        if (!preg_match('/^0[2-478][0-9]{8}$/', $clean)) {
            return 'Phone number must be a valid Australian number (10 digits starting with 02–04, 07–08).';
        }

        return null;
    }

    private function validatePassengers(array $passengers, int $required): ?string
    {
        $complete = 0;

        foreach ($passengers as $index => $p) {
            $filled = array_filter(array_map('trim', $p));
            $num    = $index + 1;

            if (empty($filled)) {
                continue;
            }

            foreach (['first_name', 'last_name', 'date_of_birth', 'gender'] as $field) {
                if (empty(trim($p[$field] ?? ''))) {
                    $label = ucfirst(str_replace('_', ' ', $field));
                    return "Passenger {$num}: {$label} is required when any field is filled.";
                }
            }

            $complete++;
        }

        if ($complete < $required) {
            return "You have {$required} passengers but only {$complete} complete set(s) of details. "
                 . 'Please complete all traveller information.';
        }

        return null;
    }

    private function validateTurnstile(?string $token): bool
    {
        if (empty($token)) {
            return true;
        }

        $result = $this->Turnstile->validateTurnstile($token, $this->request->clientIp());

        if (empty($result['success'])) {
            $this->log('Turnstile failed: ' . json_encode($result));
            return false;
        }

        return true;
    }

    // Data building
    private function buildPassengerList(array $data, int $numPassengers): array
    {
        $passengers = [[
            'first_name'    => $data['first_name'] ?? '',
            'last_name'     => $data['last_name'] ?? '',
            'email'         => $data['email'] ?? '',
            'date_of_birth' => $data['date_of_birth'] ?? '',
            'gender'        => $data['gender'] ?? '',
        ]];

        if ($numPassengers > 1 && !empty($data['passengers'])) {
            foreach ($data['passengers'] as $p) {
                $passengers[] = [
                    'first_name'    => $p['first_name'] ?? '',
                    'last_name'     => $p['last_name'] ?? '',
                    'date_of_birth' => $p['date_of_birth'] ?? '',
                    'gender'        => $p['gender'] ?? '',
                ];
            }
        }

        return $passengers;
    }

    /**
     * Creates the unified booking hierarchy:
     *   bookings → flight_bookings → flight_booking_flights + booking_passengers
     *
     * @return int|null The new parent booking id on success, null on failure.
     */
    private function persistBooking(array $data, array $flightSelection, ?array $hotelSelection, array $passengers): ?int
    {
        $bookingsTable       = $this->fetchTable('Bookings');
        $flightBookingsTable = $this->fetchTable('FlightBookings');
        $user                = $this->request->getAttribute('identity');

        // 1. Create parent booking record
        $booking = $bookingsTable->newEntity([
            'user_id'          => $user?->id,
            'first_name'       => $data['first_name'],
            'last_name'        => $data['last_name'],
            'email'            => $data['email'],
            'phone'            => $data['phone'] ?? null,
            'status'           => 'pending',
            'special_requests' => $data['special_requests'] ?? null,
            'date'             => date('Y-m-d H:i:s'),
        ]);

        if (!$bookingsTable->save($booking)) {
            $this->Flash->error('Unable to save booking. Please try again.');
            return null;
        }

        // 2. Create child flight_bookings record
        $flightBooking = $flightBookingsTable->newEntity([
            'booking_id'           => $booking->id,
            'cabin_type'           => $flightSelection['seat_type'] ?? 'economy',
            'trip_type'            => $flightSelection['trip_type'],
            'number_of_passengers' => (int)$flightSelection['passengers'],
        ]);

        if (!$flightBookingsTable->save($flightBooking)) {
            $this->Flash->error('Unable to save flight booking details. Please try again.');
            $bookingsTable->delete($booking);
            return null;
        }

        // 3. Snapshot selected flights onto the flight_booking
        $this->saveFlightSnapshot($flightBooking->id, $flightSelection);

        // 4. Create child hotel booking if hotel details are also present
        if (!empty($hotelSelection)) {
            if (!$this->saveHotelBooking($booking->id, $hotelSelection, $data)) {
                $bookingsTable->delete($booking);
                return null;
            }
        }

        // 5. Save passengers against the parent booking
        try {
            $this->saveBookingPassengers($booking->id, $passengers);
        } catch (\Exception $e) {
            $this->Flash->error($e->getMessage());
            $bookingsTable->delete($booking);
            return null;
        }

        return $booking->id;
    }

    private function saveHotelBooking(int $bookingId, array $hotelSelection, array $data): bool
    {
        $hotelBookingsTable = $this->fetchTable('HotelBookings');

        $hotelBooking = $hotelBookingsTable->newEntity([
            'booking_id'    => $bookingId,
            'hotel_id'      => $hotelSelection['hotel_id'],
            'check_in_date' => $hotelSelection['check_in_date'],
            'check_out_date'=> $hotelSelection['check_out_date'],
            'room_type'     => $data['room_type'] ?? null,
            'price'         => $hotelSelection['price'],
        ]);

        if (!$hotelBookingsTable->save($hotelBooking)) {
            $errors = $hotelBooking->getErrors();
            $this->Flash->error('Unable to save hotel booking details. Please review your information.');
            return false;
        }

        return true;
    }

    /**
     * Snapshots outbound (and optionally return) flight data onto flight_booking_flights.
     */
    private function saveFlightSnapshot(int $flightBookingId, array $selection): void
    {
        $flightBookingFlights = $this->fetchTable('FlightBookingFlights');
        $flights              = $this->fetchTable('Flights');

        $outbound = $flights->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->where(['Flights.id' => $selection['selected_outbound_id']])
            ->first();

        if (!$outbound) {
            return;
        }

        $entity = $flightBookingFlights->newEntity([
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
            $return = $flights->find()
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

        $flightBookingFlights->save($entity);
    }

    /**
     * Saves passengers against the parent booking_id.
     *
     * @throws \Exception On validation failure.
     */
    private function saveBookingPassengers(int $bookingId, array $passengers): void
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
                $formatted = $this->formatValidationErrors($errors);
                throw new \Exception('Passenger ' . ($index + 1) . ': ' . $formatted);
            }
        }
    }

    private function formatValidationErrors(array $errors): string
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
