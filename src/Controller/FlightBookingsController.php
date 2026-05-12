<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * FlightBookings Controller
 *
 * @property \App\Model\Table\FlightBookingsTable $FlightBookings
 * @property \App\Controller\Component\PaymentComponent $Payment
 */
class FlightBookingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Turnstile');
        $this->loadComponent('Payment');

        $this->Authentication->addUnauthenticatedActions(['add']);
    }

    // =========================================================================
    // Admin actions
    // =========================================================================

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->requireAdmin();

        $query = $this->FlightBookings
            ->find()
            ->contain(['Users', 'BookingPassengers', 'FlightBookingFlights']);

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query = $query->where([
                'OR' => [
                    'Users.first_name LIKE' => '%' . $search . '%',
                    'Users.last_name LIKE'  => '%' . $search . '%',
                    'Users.email LIKE'      => '%' . $search . '%',
                ],
            ]);
        }

        $this->set('flightEnquiries', $this->paginate($query));
        $this->set('flightBookings', $this->paginate($query));
    }

    /**
     * Manage method
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function manage($id = null)
    {
        $this->requireAdmin();

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        $this->set(compact('flightBooking'));
    }

    /**
     * Update status method
     *
     * @param string|null $id     FlightBooking id.
     * @param string|null $status New status.
     * @return \Cake\Http\Response|null|void Redirects to index.
     */
    public function updateStatus($id = null, $status = null)
    {
        $this->requireAdmin();

        if (!in_array($status, ['pending', 'reviewing', 'booked', 'rejected'], true)) {
            $this->Flash->error(__('Invalid status.'));
            return $this->redirect(['action' => 'index']);
        }

        $flightBooking         = $this->FlightBookings->get($id);
        $flightBooking->status = $status;

        if ($this->FlightBookings->save($flightBooking)) {
            $this->Flash->success(__('Flight enquiry status has been updated.'));
        } else {
            $this->Flash->error(__('The flight booking status could not be updated. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete method
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null Redirects to index.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->requireAdmin();

        $flightBooking = $this->FlightBookings->get($id);

        if ($this->FlightBookings->delete($flightBooking)) {
            $this->Flash->success(__('The flight booking has been deleted.'));
        } else {
            $this->Flash->error(__('The flight booking could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // =========================================================================
    // Customer-facing actions
    // =========================================================================

    /**
     * View method — customer view of their own booking.
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function view($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        if (!$user || $flightBooking->user_id !== $user->id) {
            throw new ForbiddenException('You are not authorised to view this booking.');
        }

        $this->set(compact('flightBooking'));
    }

    /**
     * My Bookings method — customer list of their own bookings.
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function myBookings()
    {
        $user = $this->request->getAttribute('identity');

        $query = $this->FlightBookings
            ->find()
            ->where(['FlightBookings.user_id' => $user->id])
            ->contain(['BookingPassengers', 'FlightBookingFlights']);

        $this->set('flightBookings', $this->paginate($query));
    }

    // =========================================================================
    // Booking submission → Stripe payment flow
    // =========================================================================

    /**
     * Handles flight booking form submission.
     *
     * Flow:
     *   1. Read flight selection from session
     *   2. Build and validate the passenger list
     *   3. Validate phone and CAPTCHA
     *   4. Persist the booking (status = 'pending')
     *   5. Redirect to Stripe Checkout
     *
     * @return \Cake\Http\Response|null|void
     */
    public function submitFromSession()
    {
        $this->request->allowMethod(['post']);

        $session   = $this->request->getSession();
        $selection = $session->read('FlightSelection');

        if (empty($selection)) {
            $this->Flash->error('Flight selection not found. Please start again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $data       = $this->request->getData();
        $passengers = $this->buildPassengerList($data, (int)($selection['passengers'] ?? 1));

        if ($error = $this->validatePhone($data['phone'] ?? '')) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        if ($error = $this->validatePassengers($passengers, (int)($selection['passengers'] ?? 1))) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        if (!$this->validateTurnstile($data['cf-turnstile-response'] ?? null)) {
            $this->Flash->error('CAPTCHA failed. Please try again.');
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $bookingId = $this->persistEnquiry($data, $selection, $passengers);

        if ($bookingId === null) {
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $session->delete('FlightSelection');

        // Redirect to Stripe Checkout
        $checkoutUrl = $this->Payment->createFlightCheckoutSession(
            $bookingId,
            $selection,
            $data['email'] ?? null
        );

        if ($checkoutUrl) {
            return $this->redirect($checkoutUrl);
        }

        // Stripe failed — fall back to plain confirmation so the booking isn't lost
        $this->Flash->warning('Payment could not be initiated right now. Your booking has been saved — our team will be in touch.');
        return $this->redirect(['controller' => 'Bookings', 'action' => 'view', $bookingId]);
    }

    /**
     * Handles Stripe's redirect back after a successful payment.
     *
     * Verifies the session with Stripe, marks the booking as 'paid',
     * then renders the confirmation view.
     *
     * @param string|null $id FlightBooking id (passed in the success URL).
     * @return \Cake\Http\Response|null|void
     */
    public function paymentSuccess($id = null)
    {
        $user      = $this->request->getAttribute('identity');
        $sessionId = $this->request->getQuery('session_id');

        if (empty($sessionId)) {
            $this->Flash->error('Invalid payment session.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        // Only the booking owner (or an admin) may land here
        if (!$user || ($user->roles !== 'admin' && $flightBooking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this page.');
        }

        $stripeSession = $this->Payment->getStripeSession($sessionId);

        if (!$stripeSession || $stripeSession->payment_status !== 'paid') {
            $this->Flash->error('Payment could not be verified. Please contact us if you were charged.');
            return $this->redirect(['action' => 'confirmation', $id]);
        }

        // Mark booking as paid (idempotent — safe to hit twice if user refreshes)
        if ($flightBooking->status !== 'paid') {
            $flightBooking->status = 'paid';
            $this->FlightBookings->save($flightBooking);
        }

        $this->Flash->success('Payment successful! Your booking is confirmed.');
        $this->set(compact('flightBooking'));
        // renders templates/FlightBookings/payment_success.php
        // (or reuse confirmation.php — see note in PaymentComponent README)
    }

    /**
     * Confirmation page — shown after submission (no-payment fallback).
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function confirmation($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        if (!$user || ($user->roles !== 'admin' && $flightBooking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this page.');
        }

        $this->set(compact('flightBooking'));
    }

    // =========================================================================
    // Validation (private)
    // =========================================================================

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

    // =========================================================================
    // Data building (private)
    // =========================================================================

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

    // =========================================================================
    // Persistence (private)
    // =========================================================================

    private function persistEnquiry(array $data, array $selection, array $passengers): ?int
    {
        $bookingsTable = $this->fetchTable('Bookings');
        $user          = $this->request->getAttribute('identity');

        $booking = $bookingsTable->newEntity([
            'user_id'      => $user?->id,
            'first_name'   => $data['first_name'],
            'last_name'    => $data['last_name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'] ?? null,
            'status'       => 'pending',
            'date'         => date('Y-m-d H:i:s'),
        ]);

        if (!$bookingsTable->save($booking)) {
            $this->Flash->error('Unable to save booking. Please try again.');
            return null;
        }

        // Save passengers
        try {
            $this->saveBookingPassengers($booking->id, $passengers);
        } catch (\Exception $e) {
            $this->Flash->error($e->getMessage());
            return null;
        }

        // Create flight booking
        $flightBookingsTable = $this->fetchTable('FlightBookings');

        $flightBooking = $flightBookingsTable->newEntity([
            'booking_id'           => $booking->id,
            'cabin_type'           => $selection['seat_type'] ?? 'economy',
            'trip_type'            => $selection['trip_type'],
            'number_of_passengers' => (int)$selection['passengers'],
            'special_requests'     => $data['special_requests'] ?? null,
        ]);

        if (!$flightBookingsTable->save($flightBooking)) {
            $this->Flash->error('Unable to save flight booking. Please try again.');
            return null;
        }

        $this->saveEnquiryFlights($flightBooking->id, $selection);

        return $booking->id;
    }

    private function saveEnquiryFlights(int $flightBookingId, array $selection): void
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

    private function saveBookingPassengers(int $flightBookingId, array $passengers): void
    {
        $passengersTable = $this->fetchTable('BookingPassengers');

        foreach ($passengers as $index => $p) {
            if (empty($p['first_name']) && empty($p['last_name'])) {
                continue;
            }

            $passenger = $passengersTable->newEntity([
                'booking_id'    => $flightBookingId,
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
