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
            ->orderBy(['country_name' => 'ASC'])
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
        $invalidMessage = null;

        // Repopulate form fields on validation failure
        $countryId = null;
        $city      = null;
        $checkIn   = null;
        $checkOut  = null;
        $minStar   = null;
        $maxPrice  = null;
        $guests    = 1;

        $q = $this->request->getQuery();
        $isSubmitted = array_key_exists('check_in', $q) || array_key_exists('check_out', $q);

        if ($isSubmitted) {
            $countryId = trim((string)($q['country_id'] ?? ''));
            $city      = trim((string)($q['city'] ?? ''));
            $checkIn   = trim((string)($q['check_in'] ?? ''));
            $checkOut  = trim((string)($q['check_out'] ?? ''));
            $minStar   = trim((string)($q['min_star'] ?? ''));
            $maxPrice  = trim((string)($q['max_price'] ?? ''));
            $guests    = (int)($q['guests'] ?? 1);

            if (empty($countryId) && empty($city)) {
                $invalidMessage = 'Please select a country and enter a city.';
            } elseif (empty($countryId)) {
                $invalidMessage = 'Please select a country.';
            } elseif (empty($city)) {
                $invalidMessage = 'Please enter a city.';
            } elseif (empty($checkIn) && empty($checkOut)) {
                $invalidMessage = 'Please enter check-in and check-out dates.';
            } elseif (empty($checkIn)) {
                $invalidMessage = 'Please enter a check-in date.';
            } elseif (empty($checkOut)) {
                $invalidMessage = 'Please enter a check-out date.';
            } else {
                $inDate  = \DateTimeImmutable::createFromFormat('Y-m-d', $checkIn);
                $outDate = \DateTimeImmutable::createFromFormat('Y-m-d', $checkOut);

                if (!$inDate || !$outDate) {
                    $invalidMessage = 'One or more dates are invalid. Please use the date picker.';
                } elseif ($inDate < new \DateTimeImmutable('today')) {
                    $invalidMessage = 'Check-in date cannot be in the past.';
                } elseif ($outDate <= $inDate) {
                    $invalidMessage = 'Check-out date must be after the check-in date.';
                } else {
                    return $this->redirect(['action' => 'results'] + ['?' => $q]);
                }
            }
        }

        $this->set(compact(
            'countries',
            'invalidMessage',
            'countryId',
            'city',
            'checkIn',
            'checkOut',
            'minStar',
            'maxPrice',
            'guests'
        ));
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

        $query->orderBy(['Hotels.star_rating' => 'DESC', 'Hotels.price_per_night' => 'ASC']);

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

        // Hand off to the unified review page — Bookings::confirm reads both
        // FlightSelection and HotelSelection from the session.
        return $this->redirect(['controller' => 'Bookings', 'action' => 'confirm']);
    }

    /**
     * Information method — redirects to unified booking information
     */
    public function information()
    {
        return $this->redirect(['controller' => 'Bookings', 'action' => 'information']);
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