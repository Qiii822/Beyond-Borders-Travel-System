<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Airlines Controller
 *
 * @property \App\Model\Table\AirlinesTable $Airlines
 */
class AirlinesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->requireAdmin();

        $query = $this->Airlines->find();
        $airlines = $this->paginate($query);

        $this->set(compact('airlines'));
    }

    /**
     * View method
     *
     * @param string|null $id Airline id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $this->requireAdmin();

        $airline = $this->Airlines->get($id, contain: ['Flights']);
        $this->set(compact('airline'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $this->requireAdmin();

        $airline = $this->Airlines->newEmptyEntity();
        if ($this->request->is('post')) {
            $airline = $this->Airlines->patchEntity($airline, $this->request->getData());
            if ($this->Airlines->save($airline)) {
                $this->Flash->success(__('The airline has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The airline could not be saved. Please, try again.'));
        }
        $this->set(compact('airline'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Airline id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $this->requireAdmin();

        $airline = $this->Airlines->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $airline = $this->Airlines->patchEntity($airline, $this->request->getData());
            if ($this->Airlines->save($airline)) {
                $this->Flash->success(__('The airline has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The airline could not be saved. Please, try again.'));
        }
        $this->set(compact('airline'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Airline id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->requireAdmin();
        
        $this->request->allowMethod(['post', 'delete']);
        $airline = $this->Airlines->get($id);
        if ($this->Airlines->delete($airline)) {
            $this->Flash->success(__('The airline has been deleted.'));
        } else {
            $this->Flash->error(__('The airline could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
