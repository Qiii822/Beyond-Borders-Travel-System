<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * Hotels Controller
 *
 * @property \App\Model\Table\HotelsTable $Hotels
 */
class HotelsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['search', 'results', 'confirm']);
    }

    private function _countryOptions(): array
    {
        return $this->fetchTable('Countries')
            ->find('list', keyField: 'id', valueField: 'country_name')
            ->order(['country_name' => 'ASC'])
            ->toArray();
    }

    /**
     * Search method - Customer hotel search page
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function search()
    {
        $countries = $this->_countryOptions();
        $this->set(compact('countries'));
    }

    /**
     * Results method - Display hotel search results
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function results()
    {
        $query = $this->Hotels->find()
            ->contain(['Countries']);

        if (!empty($this->request->getQuery('country_id'))) {
            $query->where(['Hotels.country_id' => $this->request->getQuery('country_id')]);
        }

        if (!empty($this->request->getQuery('city'))) {
            $query->where([
                'Hotels.city LIKE' => '%' . $this->request->getQuery('city') . '%'
            ]);
        }

        if (!empty($this->request->getQuery('check_in')) && !empty($this->request->getQuery('check_out'))) {
            $checkIn = $this->request->getQuery('check_in');
            $checkOut = $this->request->getQuery('check_out');
            $this->set(compact('checkIn', 'checkOut'));
        }

        if (!empty($this->request->getQuery('min_star'))) {
            $query->where(['Hotels.star_rating >=' => $this->request->getQuery('min_star')]);
        }

        if (!empty($this->request->getQuery('max_price'))) {
            $query->where(['Hotels.price_per_night <=' => $this->request->getQuery('max_price')]);
        }

        $query->order(['Hotels.star_rating' => 'DESC', 'Hotels.price_per_night' => 'ASC']);

        $hotels = $this->paginate($query);
        $this->set(compact('hotels'));
    }

    /**
     * Confirm method - Review hotel selection and pricing
     *
     * @param string|null $id Hotel id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function confirm($id = null)
    {
        $hotel = $this->Hotels->get($id, contain: ['Countries']);

        $checkIn  = $this->request->getQuery('check_in');
        $checkOut = $this->request->getQuery('check_out');
        $guests   = $this->request->getQuery('guests') ?: 1;

        $nights = (new \DateTime($checkIn))->diff(new \DateTime($checkOut))->days;
        $price  = $nights * (float)$hotel->price_per_night;

        $this->request->getSession()->write('HotelSelection', [
            'hotel_id'       => $hotel->id,
            'check_in_date'  => $checkIn,
            'check_out_date' => $checkOut,
            'guests'         => $guests,
            'price'          => $price,
        ]);

        $this->set(compact('hotel', 'checkIn', 'checkOut', 'guests'));
    }

    /**
     * Information method - Collect guest information for booking
     *
     * @param string|null $id Hotel id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function information()
    {
        $hotelSelection = $this->request->getSession()->read('HotelSelection');

        if (!$hotelSelection) {
            $this->Flash->error('Hotel selection not found. Please start your search again.');
            return $this->redirect(['action' => 'search']);
        }

        $hotel = $this->Hotels->find()
            ->contain(['Countries'])
            ->where(['Hotels.id' => $hotelSelection['hotel_id']])
            ->first();

        if (!$hotel) {
            $this->Flash->error('Selected hotel is no longer available. Please start your search again.');
            $this->request->getSession()->delete('HotelSelection');
            return $this->redirect(['action' => 'search']);
        }

        $checkIn  = $hotelSelection['check_in_date'];
        $checkOut = $hotelSelection['check_out_date'];
        $guests   = $hotelSelection['guests'];

        $loggedInUser = [];
        if ($this->Authentication->getIdentity()) {
            $usersTable = $this->fetchTable('Users');
            $user = $usersTable->get($this->Authentication->getIdentity()->get('id'));
            $loggedInUser = [
                'first_name'    => $user->first_name,
                'last_name'     => $user->last_name,
                'email'         => $user->email,
                'phone_number'  => $user->phone_number ?? '',
                'date_of_birth' => $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '',
            ];
        }

        $session  = $this->request->getSession();
        $formData = $session->consume('HotelBookingFormData');

        if ($formData) {
            $this->request = $this->request->withParsedBody($formData);
        }

        $this->set(compact('hotel', 'checkIn', 'checkOut', 'guests', 'loggedInUser'));
    }

    /**
     * Index method - Admin hotel management
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Hotels->find()
            ->contain(['Countries']);
        $hotels = $this->paginate($query);

        $this->set(compact('hotels'));
    }

    /**
     * View method
     *
     * @param string|null $id Hotel id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->requireAdmin();

        $hotel = $this->Hotels->get($id, contain: ['Countries', 'HotelBookings']);
        $this->set(compact('hotel'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $hotel = $this->Hotels->newEmptyEntity();
        if ($this->request->is('post')) {
            $hotel = $this->Hotels->patchEntity($hotel, $this->request->getData());
            if ($this->Hotels->save($hotel)) {
                $this->Flash->success(__('The hotel has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The hotel could not be saved. Please, try again.'));
        }
        $countries = $this->Hotels->Countries->find('list', limit: 200)->all();
        $this->set(compact('hotel', 'countries'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Hotel id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $hotel = $this->Hotels->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $hotel = $this->Hotels->patchEntity($hotel, $this->request->getData());
            if ($this->Hotels->save($hotel)) {
                $this->Flash->success(__('The hotel has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The hotel could not be saved. Please, try again.'));
        }
        $countries = $this->Hotels->Countries->find('list', limit: 200)->all();
        $this->set(compact('hotel', 'countries'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Hotel id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $hotel = $this->Hotels->get($id);
        if ($this->Hotels->delete($hotel)) {
            $this->Flash->success(__('The hotel has been deleted.'));
        } else {
            $this->Flash->error(__('The hotel could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
