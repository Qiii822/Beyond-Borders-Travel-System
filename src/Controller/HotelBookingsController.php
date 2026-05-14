<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * HotelBookings Controller
 *
 * @property \App\Model\Table\HotelBookingsTable $HotelBookings
 * @property \App\Controller\Component\PaymentComponent $Payment
 */
class HotelBookingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Turnstile');
        $this->loadComponent('Payment');

        $this->Authentication->addUnauthenticatedActions(['add']);
    }

    // =========================================================================
    // Admin actions
    // =========================================================================

    /**
     * Index method - Admin view of all bookings
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query        = $this->HotelBookings->find()->contain(['Users', 'Hotels']);
        $hotelBookings = $this->paginate($query);
        $this->set(compact('hotelBookings'));
    }

    /**
     * Manage method - Admin view/edit of individual booking
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null|void Renders view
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
     * Delete method
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null Redirects to index.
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

    // =========================================================================
    // Customer-facing actions
    // =========================================================================

    /**
     * My Bookings method - Customer list of their bookings
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function myBookings()
    {
        $userId = $this->Authentication->getIdentity()->id;
        $query  = $this->HotelBookings->find()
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
     */
    public function view($id = null)
    {
        $hotelBooking = $this->HotelBookings->get($id, contain: ['Users', 'Hotels']);
        $this->set(compact('hotelBooking'));
    }

    /**
     * Add method (legacy direct-add, kept for compatibility)
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add()
    {
        $hotelBooking = $this->HotelBookings->newEmptyEntity();
        if ($this->request->is('post')) {
            $data            = $this->request->getData();
            $data['user_id'] = $this->Authentication->getIdentity()->id;
            $data['status']  = 'unpaid';
            $hotelBooking    = $this->HotelBookings->patchEntity($hotelBooking, $data);
            if ($this->HotelBookings->save($hotelBooking)) {
                return $this->redirect(['action' => 'confirmation', $hotelBooking->id]);
            }
            $this->Flash->error(__('The hotel booking could not be saved. Please, try again.'));
        }
        $hotels = $this->HotelBookings->Hotels->find('list', limit: 200)->all();
        $this->set(compact('hotelBooking', 'hotels'));
    }

    /**
     * Edit method - Customer edit their booking
     *
     * @param string|null $id Hotel Booking id.
     * @return \Cake\Http\Response|null|void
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

    // =========================================================================
    // Booking submission → Stripe payment flow
    // =========================================================================

    /**
     * Handles hotel booking form submission from session-stored selection.
     *
     * Flow:
     *   1. Read hotel selection from session (set during Hotels::confirm)
     *   2. Validate CAPTCHA
     *   3. Persist the booking (status = 'unpaid')
     *   4. Redirect to Stripe Checkout
     *
     * @return \Cake\Http\Response|null|void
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

        // Validate CAPTCHA
        if (!empty($data['cf-turnstile-response'])) {
            $result = $this->Turnstile->validateTurnstile($data['cf-turnstile-response'], $this->request->clientIp());
            if (empty($result['success'])) {
                $this->Flash->error('CAPTCHA failed. Please try again.');
                $session->write('HotelBookingFormData', $data);
                return $this->redirect($this->referer());
            }
        }

        // Build and persist the booking
        $bookingsTable = $this->fetchTable('Bookings');

        $booking = $bookingsTable->newEntity([
            'user_id'           => $this->Authentication->getIdentity()?->get('id'),
            'first_name'        => $data['first_name'],
            'last_name'         => $data['last_name'],
            'email'             => $data['email'],
            'phone'             => $data['phone'] ?? null,
            'special_requests'  => $data['special_requests'] ?? null,
            'status'            => 'unpaid',
            'date'              => date('Y-m-d H:i:s'),
        ]);

        if (!$bookingsTable->save($booking)) {
            $session->write('HotelBookingFormData', $data);
            $this->Flash->error(__('The booking could not be submitted. Please, try again.'));
            return $this->redirect($this->referer());
        }

        // Save passengers if any (for hotels, maybe not, but keep for consistency)
        // For hotels, passengers might not be needed, but if there are, save them.

        $hotelBooking = $this->HotelBookings->newEmptyEntity();
        $hotelBooking = $this->HotelBookings->patchEntity($hotelBooking, [
            'booking_id'      => $booking->id,
            'hotel_id'        => $selection['hotel_id'],
            'check_in_date'   => $selection['check_in_date'],
            'check_out_date'  => $selection['check_out_date'],
            'number_of_guests' => $data['number_of_guests'] ?? 1,
            'room_type'       => $data['room_type'] ?? null,
            'special_requests' => $data['special_requests'] ?? null,
        ]);

        if (!$this->HotelBookings->save($hotelBooking)) {
            \Cake\Log\Log::debug(json_encode($hotelBooking->getErrors()));
            $session->write('HotelBookingFormData', $data);
            $this->Flash->error(__('The hotel booking could not be submitted. Please, try again.'));
            return $this->redirect($this->referer());
        }

        $session->delete('HotelSelection');

        // Redirect to Stripe Checkout
        $customerEmail = $this->Authentication->getIdentity()?->get('email') ?? ($data['email'] ?? null);

        $checkoutUrl = $this->Payment->createHotelCheckoutSession(
            $booking->id,
            $selection,
            $customerEmail
        );

        if ($checkoutUrl) {
            return $this->redirect($checkoutUrl);
        }

        // Stripe failed — fall back to confirmation so the booking isn't lost
        $this->Flash->warning('Payment could not be initiated right now. Your booking has been saved — our team will be in touch.');
        return $this->redirect(['controller' => 'Bookings', 'action' => 'view', $booking->id]);
    }

    /**
     * Handles Stripe's redirect back after a successful hotel payment.
     *
     * Verifies the Stripe session, marks the booking as 'paid',
     * then renders the confirmation view.
     *
     * @param string|null $id HotelBooking id (passed in the success URL).
     * @return \Cake\Http\Response|null|void
     */
    public function paymentSuccess($id = null)
    {
        $sessionId = $this->request->getQuery('session_id');

        if (empty($sessionId)) {
            $this->Flash->error('Invalid payment session.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $hotelBooking = $this->HotelBookings->get($id, contain: ['Users', 'Hotels']);

        // Only the booking owner may land here
        $userId = $this->Authentication->getIdentity()?->get('id');
        if (!$userId || $hotelBooking->user_id !== $userId) {
            throw new ForbiddenException('You are not authorised to view this page.');
        }

        $stripeSession = $this->Payment->getStripeSession($sessionId);

        if (!$stripeSession || $stripeSession->payment_status !== 'paid') {
            $this->Flash->error('Payment could not be verified. Please contact us if you were charged.');
            return $this->redirect(['action' => 'confirmation', $id]);
        }

        // Mark as paid — idempotent if user refreshes the success page
        if ($hotelBooking->status !== 'paid') {
            $hotelBooking->status = 'paid';
            $this->HotelBookings->save($hotelBooking);
        }

        $this->Flash->success('Payment successful! Your hotel booking is confirmed.');
        $this->set(compact('hotelBooking'));
        // renders templates/HotelBookings/payment_success.php
    }

    /**
     * Confirmation page — shown after submission (no-payment fallback).
     *
     * @param string|null $id HotelBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function confirmation($id = null)
    {
        $hotelBooking = $this->HotelBookings->get($id, contain: ['Users', 'Hotels']);
        $this->set(compact('hotelBooking'));
    }
}
