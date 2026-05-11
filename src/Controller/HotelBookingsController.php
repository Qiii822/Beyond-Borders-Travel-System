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
    /**
     * Index method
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
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $hotelBooking = $this->HotelBookings->newEmptyEntity();
        if ($this->request->is('post')) {
            $hotelBooking = $this->HotelBookings->patchEntity($hotelBooking, $this->request->getData());
            if ($this->HotelBookings->save($hotelBooking)) {
                $this->Flash->success(__('The hotel booking has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The hotel booking could not be saved. Please, try again.'));
        }
        $users = $this->HotelBookings->Users->find('list', limit: 200)->all();
        $hotels = $this->HotelBookings->Hotels->find('list', limit: 200)->all();
        $this->set(compact('hotelBooking', 'users', 'hotels'));
    }

    /**
     * Edit method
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
                $this->Flash->success(__('The hotel booking has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The hotel booking could not be saved. Please, try again.'));
        }
        $users = $this->HotelBookings->Users->find('list', limit: 200)->all();
        $hotels = $this->HotelBookings->Hotels->find('list', limit: 200)->all();
        $this->set(compact('hotelBooking', 'users', 'hotels'));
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
