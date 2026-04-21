<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * FlightEnquiries Controller
 *
 * @property \App\Model\Table\FlightEnquiriesTable $FlightEnquiries
 */
class FlightEnquiriesController extends AppController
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
        $user = $this->request->getAttribute('identity');

        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $query = $this->FlightEnquiries
            ->find()
            ->contain(['Users', 'EnquiryPassengers', 'FlightEnquiryFlights']);
        $flightEnquiries = $this->paginate($query);

        $this->set(compact('flightEnquiries'));
    }

    /**
     * View method
     *
     * @param string|null $id FlightEnquiry id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightEnquiry = $this->FlightEnquiries->get($id, [
            'contain' => ['Users', 'EnquiryPassengers', 'FlightEnquiryFlights']
        ]);

        if (
            !$user ||
            ($user->roles !== 'admin' && $flightEnquiry->user_id !== $user->id)
        ) {
            throw new ForbiddenException('You are not authorised to view this enquiry.');
        }

        $this->set(compact('flightEnquiry'));
    }

    // /**
    //  * Add method
    //  *
    //  * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
    //  */
    // public function add()
    // {
    //     $user = $this->request->getAttribute('identity');

    //     if (!$user || $user->roles !== 'admin') {
    //         throw new ForbiddenException('Admin access only.');
    //     }

    //     $flightEnquiry = $this->FlightEnquiries->newEmptyEntity();

    //     if ($this->request->is('post')) {
    //         $flightEnquiry = $this->FlightEnquiries->patchEntity(
    //             $flightEnquiry,
    //             $this->request->getData()
    //         );

    //         if ($this->FlightEnquiries->save($flightEnquiry)) {
    //             $this->Flash->success('Enquiry created.');
    //             return $this->redirect(['action' => 'index']);
    //         }
    //     }

    //     $this->set(compact('flightEnquiry'));
    // }

    public function submitFromSession()
    {
        $this->request->allowMethod(['post']);

        $session = $this->request->getSession();
        $flightSelection = $session->read('FlightSelection');

        if (empty($flightSelection)) {
            $this->Flash->error('Flight selection not found. Please start again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $data = $this->request->getData();

        // -------------------------
        // Basic validation
        // -------------------------
        foreach (['first_name', 'last_name', 'email'] as $field) {
            if (empty($data[$field])) {
                $this->Flash->error('Please provide your name and email address.');
                return $this->redirect($this->referer());
            }
        }

        // -------------------------
        // Turnstile validation
        // -------------------------
        $token = $data['cf-turnstile-response'] ?? null;

        if ($token) {
            $result = $this->Turnstile->validateTurnstile($token, $this->request->clientIp());

            if (empty($result['success'])) {
                $this->log('Turnstile failed: ' . json_encode($result));
                $this->Flash->error('CAPTCHA failed. Please try again.');
                return $this->redirect($this->referer());
            }
        }

        // -------------------------
        // User
        // -------------------------
        $user = $this->request->getAttribute('identity');
        $userId = $user?->id;

        // -------------------------
        // Create enquiry
        // -------------------------
        $flightEnquiries = $this->fetchTable('FlightEnquiries');

        $flightEnquiry = $flightEnquiries->newEntity([
            'user_id' => $userId,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'cabin_type' => $flightSelection['seat_type'] ?? 'economy',
            'trip_type' => $flightSelection['trip_type'],
            'number_of_passengers' => (int)$flightSelection['passengers'],
            'status' => 'pending',
            'special_requests' => $data['special_requests'] ?? null,
            'date' => date('Y-m-d H:i:s'),
        ]);

        if (!$flightEnquiries->save($flightEnquiry)) {
            $this->Flash->error('Unable to save enquiry. Please try again.');
            return $this->redirect($this->referer());
        }

        $flightEnquiryId = $flightEnquiry->id;

        // -------------------------
        // Save flights
        // -------------------------
        $this->saveEnquiryFlights($flightEnquiryId, $flightSelection);

        // -------------------------
        // Save passengers
        // -------------------------
        $this->saveEnquiryPassengers($flightEnquiryId, $data);

        // -------------------------
        // Cleanup session
        // -------------------------
        $session->delete('FlightSelection');

        return $this->redirect([
            'controller' => 'FlightEnquiries',
            'action' => 'confirmation',
            $flightEnquiryId
        ]);
    }

    private function saveEnquiryFlights(int $flightEnquiryId, array $selection): void
    {
        $flightEnquiryFlights = $this->fetchTable('FlightEnquiryFlights');
        $flights = $this->fetchTable('Flights');

        $outbound = $flights->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->where(['Flights.id' => $selection['selected_outbound_id']])
            ->first();

        if (!$outbound) {
            return;
        }

        $entity = $flightEnquiryFlights->newEntity([
            'enquiry_id' => $flightEnquiryId,
            'outbound_flight_id' => $outbound->id,
            'outbound_airline_name' => $outbound->airline->name,
            'outbound_departure_airport' => $outbound->departure_airport->code,
            'outbound_arrival_airport' => $outbound->arrival_airport->code,
            'outbound_departure_time' => $outbound->departure_time,
            'outbound_arrival_time' => $outbound->arrival_time,
            'outbound_price' => $outbound->price,
        ]);

        if (
            ($selection['trip_type'] ?? null) === 'return' &&
            !empty($selection['selected_return_id'])
        ) {
            $return = $flights->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where(['Flights.id' => $selection['selected_return_id']])
                ->first();

            if ($return) {
                $entity->return_flight_id = $return->id;
                $entity->return_airline_name = $return->airline->name;
                $entity->return_departure_airport = $return->departure_airport->code;
                $entity->return_arrival_airport = $return->arrival_airport->code;
                $entity->return_departure_time = $return->departure_time;
                $entity->return_arrival_time = $return->arrival_time;
                $entity->return_price = $return->price;
            }
        }

        $flightEnquiryFlights->save($entity);
    }

    private function saveEnquiryPassengers(int $flightEnquiryId, array $data): void
    {
        $passengersTable = $this->fetchTable('EnquiryPassengers');

        // -------------------------
        // Lead traveller (always saved as a passenger record)
        // -------------------------
        if (!empty($data['first_name']) && !empty($data['last_name'])) {
            $leadPassenger = $passengersTable->newEntity([
                'enquiry_id' => $flightEnquiryId,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
            ]);

            $passengersTable->save($leadPassenger);
        }

        // -------------------------
        // Additional travellers
        // -------------------------
        foreach (($data['passengers'] ?? []) as $passengerData) {
            if (empty($passengerData['first_name']) || empty($passengerData['last_name'])) {
                continue;
            }

            $passenger = $passengersTable->newEntity([
                'enquiry_id' => $flightEnquiryId,
                'first_name' => $passengerData['first_name'],
                'last_name' => $passengerData['last_name'],
                'date_of_birth' => $passengerData['date_of_birth'] ?? null,
                'gender' => $passengerData['gender'] ?? null,
            ]);

            $passengersTable->save($passenger);
        }
    }

    /**
     * Confirmation page
     */
    public function confirmation($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightEnquiry = $this->FlightEnquiries->get($id, [
            'contain' => ['Users', 'EnquiryPassengers', 'FlightEnquiryFlights']
        ]);

        if (
            !$user ||
            (
                $user->roles !== 'admin' &&
                $flightEnquiry->user_id !== $user->id
            )
        ) {
            throw new ForbiddenException('You are not authorised to view this enquiry.');
        }

        $this->set(compact('flightEnquiry'));
    }


    /**
     * Update status method
     *
     * @param string|null $id FlightEnquiry id.
     * @param string|null $status New status.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function updateStatus($id = null, $status = null)
    {
        $user = $this->request->getAttribute('identity');

        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        if (!in_array($status, ['pending', 'reviewing', 'booked', 'rejected'])) {
            $this->Flash->error(__('Invalid status.'));
            return $this->redirect(['action' => 'index']);
        }

        $flightEnquiry = $this->FlightEnquiries->get($id);
        $flightEnquiry->status = $status;

        if ($this->FlightEnquiries->save($flightEnquiry)) {
            $this->Flash->success(__('Flight enquiry status has been updated.'));
        } else {
            $this->Flash->error(__('The flight enquiry status could not be updated. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete method
     *
     * @param string|null $id FlightEnquiry id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $user = $this->request->getAttribute('identity');

        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $flightEnquiry = $this->FlightEnquiries->get($id);
        if ($this->FlightEnquiries->delete($flightEnquiry)) {
            $this->Flash->success(__('The flight enquiry has been deleted.'));
        } else {
            $this->Flash->error(__('The flight enquiry could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
