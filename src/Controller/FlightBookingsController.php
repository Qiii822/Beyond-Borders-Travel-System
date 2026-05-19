<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\BookingService;
use App\Service\PassengerService;
use Cake\Http\Exception\ForbiddenException;

/**
 * FlightBookings Controller
 *
 * @property \App\Model\Table\FlightBookingsTable $FlightBookings
 * @property \App\Controller\Component\PaymentComponent $Payment
 */
class FlightBookingsController extends AppController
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
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $this->requireAdmin();

        $query = $this->FlightBookings
            ->find()
            ->contain(['Users', 'BookingPassengers', 'FlightBookingFlights']);

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query = $query->where([
                'OR' => [
                    'Users.first_name LIKE' => '%' . $search . '%',
                    'Users.last_name LIKE'  => '%' . $search . '%',
                    'Users.email LIKE'      => '%' . $search . '%',
                ],
            ]);
        }

        $this->set('flightEnquiries', $this->paginate($query));
        $this->set('flightBookings', $this->paginate($query));
    }

    /**
     * Manage method
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function manage($id = null)
    {
        $this->requireAdmin();

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        $this->set(compact('flightBooking'));
    }

    /**
     * Update status method
     *
     * @param string|null $id     FlightBooking id.
     * @param string|null $status New status.
     * @return \Cake\Http\Response|null|void Redirects to index.
     */
    public function updateStatus($id = null, $status = null)
    {
        $this->requireAdmin();

        if (!in_array($status, ['pending', 'reviewing', 'booked', 'rejected'], true)) {
            $this->Flash->error(__('Invalid status.'));
            return $this->redirect(['action' => 'index']);
        }

        $flightBooking         = $this->FlightBookings->get($id);
        $flightBooking->status = $status;

        if ($this->FlightBookings->save($flightBooking)) {
            $this->Flash->success(__('Flight enquiry status has been updated.'));
        } else {
            $this->Flash->error(__('The flight booking status could not be updated. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    /**
     * Delete method
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null Redirects to index.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->requireAdmin();

        $flightBooking = $this->FlightBookings->get($id);

        if ($this->FlightBookings->delete($flightBooking)) {
            $this->Flash->success(__('The flight booking has been deleted.'));
        } else {
            $this->Flash->error(__('The flight booking could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // =========================================================================
    // Customer-facing actions
    // =========================================================================

    /**
     * View method — customer view of their own booking.
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function view($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        if (!$user || $flightBooking->user_id !== $user->id) {
            throw new ForbiddenException('You are not authorised to view this booking.');
        }

        $this->set(compact('flightBooking'));
    }

    /**
     * My Bookings method — customer list of their own bookings.
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    // =========================================================================
    // Booking submission → Stripe payment flow
    // =========================================================================

    /**
     * Handles flight booking form submission.
     *
     * Flow:
     *   1. Read flight selection from session
     *   2. Build and validate the passenger list
     *   3. Validate phone and CAPTCHA
     *   4. Persist the booking (status = 'unpaid')
     *   5. Redirect to Stripe Checkout
     *
     * @return \Cake\Http\Response|null|void
     */
    public function submitFromSession()
    {
        $this->request->allowMethod(['post']);

        $session   = $this->request->getSession();
        $selection = $session->read('FlightSelection');

        if (empty($selection)) {
            $this->Flash->error('Flight selection not found. Please start again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $data            = $this->request->getData();
        $passengerService = new PassengerService();
        $passengers      = $passengerService->buildList($data, (int)($selection['passengers'] ?? 1));

        if ($error = $passengerService->validatePhone($data['phone'] ?? '')) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        if ($error = $passengerService->validatePassengers($passengers, (int)($selection['passengers'] ?? 1))) {
            $this->Flash->error($error);
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        if (!$this->validateTurnstile($data['cf-turnstile-response'] ?? null)) {
            $this->Flash->error('CAPTCHA failed. Please try again.');
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $userId = $this->request->getAttribute('identity')?->id;

        try {
            $bookingService = new BookingService();
            $bookingId      = $bookingService->createFlightBooking($data, $selection, $passengers, $userId);
        } catch (\RuntimeException $e) {
            $this->Flash->error($e->getMessage());
            $session->write('FlightBookingFormData', $data);
            return $this->redirect($this->referer());
        }

        $session->delete('FlightSelection');

        $checkoutUrl = $this->Payment->createFlightCheckoutSession(
            $bookingId,
            $selection,
            $data['email'] ?? null
        );

        if ($checkoutUrl) {
            return $this->redirect($checkoutUrl);
        }

        $this->Flash->warning('Payment could not be initiated right now. Your booking has been saved — our team will be in touch.');
        return $this->redirect(['controller' => 'Bookings', 'action' => 'view', $bookingId]);
    }

    /**
     * Confirmation page — shown after submission (no-payment fallback).
     *
     * @param string|null $id FlightBooking id.
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function confirmation($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $flightBooking = $this->FlightBookings->get($id, [
            'contain' => ['Users', 'BookingPassengers', 'FlightBookingFlights'],
        ]);

        if (!$user || ($user->roles !== 'admin' && $flightBooking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this page.');
        }

        $this->set(compact('flightBooking'));
    }

    // =========================================================================
    // Validation (private)
    // =========================================================================

    private function validateTurnstile(?string $token): bool
    {
        if (empty($token)) {
            return true;
        }

        $result = $this->Turnstile->validateTurnstile($token, $this->request->clientIp());

        if (empty($result['success'])) {
            $this->log('Turnstile failed: ' . json_encode($result));
            return false;
        }

        return true;
    }
}