<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * FlightBookings Controller
 *
 * @property \App\Model\Table\FlightBookingsTable $FlightBookings
 */
class FlightBookingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Load Turnstile component for CAPTCHA
        $this->loadComponent('Turnstile');

        $this->Authentication->addUnauthenticatedActions(['add']);
    }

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
                    'Users.last_name LIKE' => '%' . $search . '%',
                    'Users.email LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $this->set('flightEnquiries', $this->paginate($query));
        $this->set('flightBookings', $this->paginate($query));
    }

    /**
     * View method — customer-facing view of their own enquiry.
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        if (!$user || $flightBooking->user_id !== $user->id) {
            throw new ForbiddenException('You are not authorised to view this enquiry.');
        }

        $this->set(compact('flightBooking'));
    }

    /**
     * My Enquiries method — customer-facing list of their own enquiries.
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

    /**
     * Manage method
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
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
     * Handles flight booking submission from session-stored flight selection.
     *
     * Flow:
     *   1. Read flight selection from session (set during flight search)
     *   2. Build a unified passenger list from POST data
     *   3. Validate phone, passengers, and CAPTCHA — redirect back on any failure
     *   4. Persist enquiry, flights, and passengers
     *   5. Clear the session and redirect to confirmation
     *
     * @return \Cake\Http\Response|null|void Redirects on success or failure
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

        // Validate in order: phone → passengers → CAPTCHA.
        // Phone is validated first as it is the most basic lead-traveller requirement.
        if ($error = $this->validatePhone($data['phone'] ?? '')) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data); // <-- add
            return $this->redirect($this->referer());
        }

        if ($error = $this->validatePassengers($passengers, (int)($selection['passengers'] ?? 1))) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data); // <-- add
            return $this->redirect($this->referer());
        }

        if (!$this->validateTurnstile($data['cf-turnstile-response'] ?? null)) {
            $this->Flash->error('CAPTCHA failed. Please try again.');
            $session->write('FlightBookingFormData', $data); // <-- add
            return $this->redirect($this->referer());
        }

        $flightBookingId = $this->persistEnquiry($data, $selection, $passengers);

        if ($flightBookingId === null) {
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $session->delete('FlightSelection');

        return $this->redirect(['action' => 'confirmation', $flightBookingId]);
    }

    /**
     * Confirmation page — shown after a successful submission.
     *
     * Accessible by the submitting user or an admin. Guests are matched by
     * user_id being null on both sides — confirmed enquiries without accounts
     * should be accessed via a signed URL or token rather than this action.
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function confirmation($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        if (!$user || ($user->roles !== 'admin' && $flightBooking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this enquiry.');
        }

        $this->set(compact('flightBooking'));
    }

    /**
     * Update status method
     *
     * @param string|null $id FlightBooking id.
     * @param string|null $status New status.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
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
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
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
    // Validation
    // =========================================================================

    /**
     * Validates the lead traveller's phone number.
     *
     * The format rule is also defined on FlightBookingsTable, but we validate
     * here first so we can give the user an immediate, human-readable flash
     * message rather than relying on entity errors being bubbled up.
     *
     * @return string|null Error message on failure, null on success.
     */
    private function validatePhone(string $phone): ?string
    {
        $phone = trim($phone);

        if (empty($phone)) {
            return 'Lead traveller: phone number is required.';
        }

        // Strip internal whitespace before matching — users commonly type
        // numbers with spaces (e.g. "04xx xxx xxx").
        $clean = preg_replace('/\s+/', '', $phone);

        // Original regex used [2-4,7-8] which included a literal comma.
        // Corrected to [2-478] to match only the intended digit ranges.
        if (!preg_match('/^0[2-478][0-9]{8}$/', $clean)) {
            return 'Phone number must be a valid Australian number (10 digits starting with 02–04, 07–08).';
        }

        return null;
    }

    /**
     * Validates the full passenger list against the required passenger count.
     *
     * Each passenger must have all four fields (first name, last name, date of
     * birth, gender) if any field is filled. Entirely blank rows are ignored —
     * they indicate the form rendered extra passenger slots that were not used.
     *
     * @param array $passengers Pre-built list from buildPassengerList().
     * @param int   $required   Number of passengers from the flight selection.
     * @return string|null Error message on failure, null on success.
     */
    private function validatePassengers(array $passengers, int $required): ?string
    {
        $complete = 0;

        foreach ($passengers as $index => $p) {
            $filled = array_filter(array_map('trim', $p));
            $num    = $index + 1;

            // Skip entirely blank rows — these are unused extra passenger slots
            if (empty($filled)) {
                continue;
            }

            $fields = ['first_name', 'last_name', 'date_of_birth', 'gender'];
            foreach ($fields as $field) {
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

    /**
     * Validates the Cloudflare Turnstile CAPTCHA token.
     *
     * Returns true without hitting the API when no token is present — the
     * Turnstile widget may not load for users with aggressive ad blockers, so
     * we treat an absent token as a soft pass rather than a hard block.
     * Tighten this if abuse becomes a problem.
     *
     * @return bool True on success or absent token, false on explicit failure.
     */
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
    // Data building
    // =========================================================================

    /**
     * Builds a flat, uniform list of passenger arrays from raw POST data.
     *
     * Index 0 is always the lead traveller (taken from top-level POST fields).
     * Additional passengers come from the nested `passengers` array in POST.
     *
     * Building this once and passing it through validation → persistence avoids
     * the duplication that existed in the original code, where the same array
     * was constructed separately in the validation block and in saveBookingPassengers().
     *
     * @param array $data        Raw POST data.
     * @param int   $numPassengers Total passenger count from the flight selection.
     * @return array Uniform list of passenger arrays.
     */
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
    // Persistence
    // =========================================================================

    /**
     * Saves the enquiry, its flights, and its passengers in sequence.
     *
     * Kept as a single method so submitFromSession() doesn't need to know the
     * order of operations or handle mid-save failures itself. Each sub-step
     * sets its own flash message on failure so the user gets a specific error.
     *
     * @param array $data       Raw POST data.
     * @param array $selection  Flight selection from session.
     * @param array $passengers Pre-built, pre-validated passenger list.
     * @return int|null New enquiry ID on success, null on any failure.
     */
    private function persistEnquiry(array $data, array $selection, array $passengers): ?int
    {
        $flightBookingsTable = $this->fetchTable('FlightBookings');
        $user                 = $this->request->getAttribute('identity');

        $flightBooking = $flightBookingsTable->newEntity([
            'user_id'              => $user?->id,
            'first_name'           => $data['first_name'],
            'last_name'            => $data['last_name'],
            'email'                => $data['email'],
            // phone was previously validated and then discarded — it is now
            // persisted so staff can contact the lead traveller directly.
            'phone'                => $data['phone'] ?? null,
            'cabin_type'           => $selection['seat_type'] ?? 'economy',
            'trip_type'            => $selection['trip_type'],
            'number_of_passengers' => (int)$selection['passengers'],
            'status'               => 'pending',
            'special_requests'     => $data['special_requests'] ?? null,
            'date'                 => date('Y-m-d H:i:s'),
        ]);

        if (!$flightBookingsTable->save($flightBooking)) {
            $this->Flash->error('Unable to save enquiry. Please try again.');
            return null;
        }

        $this->saveEnquiryFlights($flightBooking->id, $selection);

        try {
            $this->saveBookingPassengers($flightBooking->id, $passengers);
        } catch (\Exception $e) {
            $this->Flash->error($e->getMessage());
            return null;
        }

        return $flightBooking->id;
    }

    /**
     * Saves outbound (and optionally return) flight details against the enquiry.
     *
     * Flight data is snapshotted onto the FlightBookingFlights record rather than
     * just storing the flight ID, so the enquiry remains accurate even if the
     * Flights table is updated or the flight is removed later.
     *
     * @param int   $flightBookingId The saved enquiry ID.
     * @param array $selection       Flight selection from session.
     */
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

    /**
     * Saves all passengers against the enquiry.
     *
     * Receives the pre-built, pre-validated passenger list from buildPassengerList()
     * rather than re-building it from raw POST data, avoiding the duplication
     * present in the original code.
     *
     * @param int   $flightBookingId The saved enquiry ID.
     * @param array $passengers      Pre-built passenger list.
     * @throws \Exception On entity-level validation failure with a formatted message.
     */
    private function saveBookingPassengers(int $flightBookingId, array $passengers): void
    {
        $passengersTable = $this->fetchTable('BookingPassengers');

        foreach ($passengers as $index => $p) {
            // Skip completely blank rows — unused extra passenger form slots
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

    // =========================================================================
    // Helpers
    // =========================================================================

    /**
     * Throws ForbiddenException if the current user is not an admin.
     *
     * Extracted from the repeated three-line guard that appeared in index(),
     * updateStatus(), and delete().
     */
    private function requireAdmin(): void
    {
        $user = $this->request->getAttribute('identity');

        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }
    }

    /**
     * Formats a nested CakePHP entity error array into a single readable string.
     *
     * Only the first error per field is included to keep messages concise.
     *
     * @param array $errors Nested error array from entity->getErrors().
     * @return string Comma-separated "Field: message" pairs.
     */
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
