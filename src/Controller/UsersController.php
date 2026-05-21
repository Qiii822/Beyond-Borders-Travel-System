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
    use ImageUploadTrait;

    public function index()
    {
        $this->requireAdmin();

        $query = $this->Users->find();

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query = $query->where([
                'OR' => [
                    'Users.email LIKE' => '%' . $search . '%',
                    'Users.roles LIKE' => '%' . $search . '%',
                ],
            ]);
        }

        $this->set('users', $this->paginate($query));
    }

    public function view($id = null)
    {
        if (!$id) {
            $id = $this->Authentication->getIdentity()->getIdentifier();
        }

        $user = $this->Users->get($id);
        $this->set(compact('user'));
    }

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

    public function edit($id = null)
    {
        $user = $this->Users->get($id);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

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

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->requireAdmin();

        $user = $this->Users->get($id);

        // Prevent deleting admin accounts
        if ($user->roles === 'admin') {
            $this->Flash->error(__('Admin accounts cannot be deleted.'));
            return $this->redirect(['action' => 'index']);
        }

        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. They may have existing bookings or enquiries.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Profile — logged-in user's account page.
     *
     * Loads the 3 most recent unified bookings (with enough child data to
     * render a meaningful summary line) for the preview panel.
     */
    public function profile()
    {
        $identity = $this->request->getAttribute('identity');

        if (!$identity) {
            return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
        }

        $user = $this->Users->get($identity->id);

        $bookingsTable  = $this->getTableLocator()->get('Bookings');
        $recentBookings = $bookingsTable
            ->find()
            ->where(['Bookings.user_id' => $user->id])
        ->contain([
            'FlightBookings' => ['FlightBookingFlights'],
            'HotelBookings'  => ['Hotels'],
            'PackageBookings' => ['Packages'],
        ])
            ->orderBy(['Bookings.date' => 'DESC'])
            ->limit(3)
            ->toArray();

        $this->set(compact('user', 'recentBookings'));
    }

    public function editProfile()
    {
        $identity = $this->request->getAttribute('identity');

        if (!$identity) {
            return $this->redirect(['controller' => 'Auth', 'action' => 'login']);
        }

        $user = $this->Users->get($identity->id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();
            unset($data['profile_photo']); // remove file object before patching
            $user = $this->Users->patchEntity($user, $data, [
                'fields' => ['first_name', 'last_name', 'date_of_birth', 'gender', 'phone_number'],
            ]);

            $this->handleImageUpload($user, 'profile_photo', [
                'upload_dir'    => WWW_ROOT . 'uploads' . DS . 'profiles' . DS,
                'prefix'        => 'user_' . $user->id . '_',
                'leading_slash' => true,
                'delete_field'  => 'delete_photo',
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
