<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * HotelBookings Controller
 *
 * @property \App\Model\Table\HotelBookingsTable $HotelBookings
 */
class HotelBookingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        // Load Turnstile component for CAPTCHA
        $this->loadComponent('Turnstile');

        $this->Authentication->addUnauthenticatedActions(['add']);
    }
    /**
     * Index method - Admin view of all bookings
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->HotelBookings->find()
            ->contain(['Users', 'Hotels']);
        $hotelBookings = $this->paginate($query);

        $this->set(compact('hotelBookings'));
    }

    /**
     * Manage method - Admin view and manage individual booking
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function manage($id = null)
    {
        $hotelBooking = $this->HotelBookings->get($id, contain: ['Users', 'Hotels']);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $hotelBooking = $this->HotelBookings->patchEntity($hotelBooking, $this->request->getData());
            if ($this->HotelBookings->save($hotelBooking)) {
                $this->Flash->success(__('The hotel booking has been updated.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The hotel booking could not be updated. Please, try again.'));
        }
        $this->set(compact('hotelBooking'));
    }

    /**
     * My Bookings method - Customer view of their bookings
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function myBookings()
    {
        $userId = $this->Authentication->getIdentity()->id;
        $query = $this->HotelBookings->find()
            ->where(['user_id' => $userId])
            ->contain(['Hotels']);
        $hotelBookings = $this->paginate($query);

        $this->set(compact('hotelBookings'));
    }

    /**
     * View method
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $hotelBooking = $this->HotelBookings->get($id, contain: ['Users', 'Hotels']);
        $this->set(compact('hotelBooking'));
    }

    /**
     * Add method - Customer hotel booking request
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $hotelBooking = $this->HotelBookings->newEmptyEntity();
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['user_id'] = $this->Authentication->getIdentity()->id;
            $data['status'] = 'pending';
            $hotelBooking = $this->HotelBookings->patchEntity($hotelBooking, $data);
            if ($this->HotelBookings->save($hotelBooking)) {
                return $this->redirect(['action' => 'confirmation', $hotelBooking->id]);
            }
            $this->Flash->error(__('The hotel booking could not be saved. Please, try again.'));
        }
        $hotels = $this->HotelBookings->Hotels->find('list', limit: 200)->all();
        $this->set(compact('hotelBooking', 'hotels'));
    }

    /**
     * Confirmation method - Show booking confirmation after successful submission
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function confirmation($id = null)
    {
        $hotelBooking = $this->HotelBookings->get($id, contain: ['Users', 'Hotels']);
        $this->set(compact('hotelBooking'));
    }

    /**
     * Edit method - Customer edit their booking
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $hotelBooking = $this->HotelBookings->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $hotelBooking = $this->HotelBookings->patchEntity($hotelBooking, $this->request->getData());
            if ($this->HotelBookings->save($hotelBooking)) {
                $this->Flash->success(__('The hotel booking has been updated.'));

                return $this->redirect(['action' => 'myBookings']);
            }
            $this->Flash->error(__('The hotel booking could not be updated. Please, try again.'));
        }
        $hotels = $this->HotelBookings->Hotels->find('list', limit: 200)->all();
        $this->set(compact('hotelBooking', 'hotels'));
    }

    /**
     * Submit From Session method - Create hotel booking from information form
     *
     * @return \Cake\Http\Response|null|void Redirects on successful submission
     */
    public function submitFromSession()
    {
        if (!$this->request->is('post')) {
            return $this->redirect(['controller' => 'Hotels', 'action' => 'search']);
        }

        $session   = $this->request->getSession();
        $selection = $session->read('HotelSelection');

        if (empty($selection)) {
            $this->Flash->error('Your session has expired. Please search again.');
            return $this->redirect(['controller' => 'Hotels', 'action' => 'search']);
        }

        $data = $this->request->getData();

        if (!empty($data['cf-turnstile-response'])) {
            $result = $this->Turnstile->validateTurnstile($data['cf-turnstile-response'], $this->request->clientIp());
            if (empty($result['success'])) {
                $this->Flash->error('CAPTCHA failed. Please try again.');
                $session->write('HotelBookingFormData', $data);
                return $this->redirect($this->referer());
            }
        }

        $data['hotel_id']       = $selection['hotel_id'];
        $data['check_in_date']  = $selection['check_in_date'];
        $data['check_out_date'] = $selection['check_out_date'];
        $data['price']          = $selection['price'];
        $data['user_id']        = $this->Authentication->getIdentity()?->get('id');
        $data['status']         = 'pending';

        $hotelBooking = $this->HotelBookings->newEmptyEntity();
        $hotelBooking = $this->HotelBookings->patchEntity($hotelBooking, $data);

        if ($this->HotelBookings->save($hotelBooking)) {
            $session->delete('HotelSelection');
            $this->Flash->success(__('Your hotel booking request has been submitted successfully.'));
            return $this->redirect(['action' => 'confirmation', $hotelBooking->id]);
        }

        \Cake\Log\Log::debug(json_encode($hotelBooking->getErrors()));
        $session->write('HotelBookingFormData', $data);
        $this->Flash->error(__('The hotel booking could not be submitted. Please, try again.'));
        return $this->redirect($this->referer());
    }

    /**
     * Delete method
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $hotelBooking = $this->HotelBookings->get($id);
        if ($this->HotelBookings->delete($hotelBooking)) {
            $this->Flash->success(__('The hotel booking has been deleted.'));
        } else {
            $this->Flash->error(__('The hotel booking could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
