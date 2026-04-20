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
            ->contain(['EnquiryGuests', 'FlightEnquiryFlights']);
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
        $flightEnquiry = $this->FlightEnquiries->get($id, contain: ['EnquiryGuests', 'FlightEnquiryFlights']);
        $this->set(compact('flightEnquiry'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $flightEnquiry = $this->FlightEnquiries->newEmptyEntity();
        if ($this->request->is('post')) {
            $flightEnquiry = $this->FlightEnquiries->patchEntity($flightEnquiry, $this->request->getData());
            $flightEnquiry->user_id = 1;
            $flightEnquiry->date = date('Y-m-d H:i:s');

            if ($this->FlightEnquiries->save($flightEnquiry)) {
                $this->Flash->success(__('Thank you for your flight enquiry. We will get back to you as soon as possible!'));
                return $this->redirect(['action' => 'add']);
            }
            $this->Flash->error(__('The flight enquiry could not be saved. Please, try again.'));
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
