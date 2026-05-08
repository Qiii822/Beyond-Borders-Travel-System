<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * Users Controller
 *
 * @property \App\Model\Table\UsersTable $Users
 */
class UsersController extends AppController
{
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

        $query = $this->Users->find();

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query = $query->where([
                'OR' => [
                    'Users.email LIKE' => '%' . $search . '%',
                    'Users.roles LIKE' => '%' . $search . '%',
                ]
            ]);
        }

        $users = $this->paginate($query);

        $this->set(compact('users'));
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        // If no ID is provided, get the ID of the person currently logged in
        if (!$id) {
            $id = $this->Authentication->getIdentity()->getIdentifier();
        }

        $user = $this->Users->get($id);
        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // If password is blank, remove it so the existing hash is kept
            if (empty($data['password']) && empty($data['password_confirm'])) {
                unset($data['password'], $data['password_confirm']);
            }

            $user = $this->Users->patchEntity($user, $data);
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function profile()
    {
        $identity = $this->request->getAttribute('identity');

        if (!$identity) {
            return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
        }

        $user = $this->Users->get($identity->id);

        // Load recent flight enquiries for preview
        $flightEnquiriesTable = $this->getTableLocator()->get('FlightEnquiries');
        $flightEnquiries = $flightEnquiriesTable
            ->find()
            ->where(['user_id' => $user->id])
            ->contain(['EnquiryPassengers', 'FlightEnquiryFlights.Flights'])
            ->limit(3)
            ->order(['created' => 'DESC'])
            ->toArray();

        // Load airport names for destinations
        $airportIds = [];
        foreach ($flightEnquiries as $enquiry) {
            if (!empty($enquiry->flight_enquiry_flights) && !empty($enquiry->flight_enquiry_flights[0]->flight) && !empty($enquiry->flight_enquiry_flights[0]->flight->arrival_airport_id)) {
                $airportIds[] = $enquiry->flight_enquiry_flights[0]->flight->arrival_airport_id;
            }
        }
        $airportIds = array_unique($airportIds);
        $airportsTable = $this->getTableLocator()->get('Airports');
        $airports = !empty($airportIds) ? $airportsTable->find()->where(['id IN' => $airportIds])->toArray() : [];
        $airportMap = [];
        foreach ($airports as $airport) {
            $airportMap[$airport->id] = $airport->name;
        }

        $this->set(compact('user', 'flightEnquiries', 'airportMap'));
    }

    public function editProfile()
    {
        $identity = $this->request->getAttribute('identity');

        if (!$identity) {
            return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
        }

        $user = $this->Users->get($identity->id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData(), [
                'fields' => ['first_name', 'last_name', 'date_of_birth', 'gender', 'phone_number'],
            ]);

            if ($this->Users->save($user)) {
                $this->Flash->success('Your profile has been updated.');
                return $this->redirect(['action' => 'profile']);
            }

            $this->Flash->error('Your profile could not be updated. Please try again.');
        }

        $this->set(compact('user'));
    }
}
