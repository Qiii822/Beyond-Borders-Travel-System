<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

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

        $this->Authentication->addUnauthenticatedActions([]);
    }

    /**
     * Index — deprecated. Redirect to Bookings index.
     */
    public function index()
    {
        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Manage — deprecated. Redirect to Bookings manage.
     */
    public function manage($id = null)
    {
        $this->requireAdmin();
        if ($id) {
            $hotelBooking = $this->HotelBookings->get($id, ['contain' => ['Bookings']]);
            return $this->redirect(['controller' => 'Bookings', 'action' => 'manage', $hotelBooking->booking->id]);
        }
        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Update status — admin only.
     */
    public function updateStatus($id = null, $status = null)
    {
        $this->requireAdmin();

        if (!in_array($status, ['pending', 'reviewing', 'booked', 'rejected'], true)) {
            $this->Flash->error(__('Invalid status.'));
            return $this->redirect(['action' => 'index']);
        }

        $hotelBooking  = $this->HotelBookings->get($id, ['contain' => ['Bookings']]);
        $bookingsTable = $this->fetchTable('Bookings');

        $hotelBooking->booking->status = $status;

        if ($bookingsTable->save($hotelBooking->booking)) {
            $this->Flash->success(__('Hotel booking status has been updated.'));
        } else {
            $this->Flash->error(__('The status could not be updated. Please try again.'));
        }

        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Delete — admin only. Deletes the parent booking (cascades to hotel_bookings).
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->requireAdmin();

        $hotelBooking  = $this->HotelBookings->get($id, ['contain' => ['Bookings']]);
        $bookingsTable = $this->fetchTable('Bookings');

        if ($bookingsTable->delete($hotelBooking->booking)) {
            $this->Flash->success(__('The hotel booking has been deleted.'));
        } else {
            $this->Flash->error(__('The hotel booking could not be deleted. Please try again.'));
        }

        return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
    }

    /**
     * Submit From Session — create hotel booking from session-stored hotel selection.
     *
     * Flow:
     *   1. Read HotelSelection from session
     *   2. Validate CAPTCHA
     *   3. Create parent bookings record (contact + status)
     *   4. Create child hotel_bookings record (hotel + dates + price)
     *   5. Clear session and redirect to the unified Booking view
     */
    public function submitFromSession()
    {
        if (!$this->request->is('post')) {
            return $this->redirect(['controller' => 'Hotels', 'action' => 'search']);
        }

        $session   = $this->request->getSession();
        $selection = $session->read('HotelSelection');

        // If session data is missing, try to restore from hidden form fields
        if (empty($selection) && $this->request->getData('_hotelSelection')) {
            $selection = json_decode($this->request->getData('_hotelSelection'), true);
            $session->write('HotelSelection', $selection);
        }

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

        $bookingsTable     = $this->fetchTable('Bookings');
        $hotelBookingsTable = $this->HotelBookings;
        $userId            = $this->Authentication->getIdentity()?->get('id');

        // 1. Create parent booking record
        $booking = $bookingsTable->newEntity([
            'user_id'          => $userId,
            'first_name'       => $data['first_name'] ?? '',
            'last_name'        => $data['last_name'] ?? '',
            'email'            => $data['email'] ?? '',
            'phone'            => $data['phone'] ?? '',
            'status'           => 'pending',
            'special_requests' => $data['special_requests'] ?? null,
            'date'             => date('Y-m-d H:i:s'),
        ]);

        if (!$bookingsTable->save($booking)) {
            \Cake\Log\Log::debug('Booking save errors: ' . json_encode($booking->getErrors()));
            $session->write('HotelBookingFormData', $data);
            $this->Flash->error(__('The booking could not be submitted. Please try again.'));
            return $this->redirect($this->referer());
        }

        // 2. Create child hotel_bookings record
        $hotelBooking = $hotelBookingsTable->newEntity([
            'booking_id'    => $booking->id,
            'hotel_id'      => $selection['hotel_id'],
            'check_in_date' => $selection['check_in_date'],
            'check_out_date'=> $selection['check_out_date'],
            'room_type'     => $data['room_type'] ?? null,
            'price'         => $selection['price'],
        ]);

        if ($hotelBookingsTable->save($hotelBooking)) {
            $session->delete('HotelSelection');
            $this->Flash->success(__('Your hotel booking request has been submitted successfully.'));
            return $this->redirect(['controller' => 'Bookings', 'action' => 'confirmation', $booking->id]);
        }

        \Cake\Log\Log::debug('HotelBooking save errors: ' . json_encode($hotelBooking->getErrors()));
        // Roll back parent booking if child fails
        $bookingsTable->delete($booking);
        $session->write('HotelBookingFormData', $data);
        $this->Flash->error(__('The hotel booking could not be submitted. Please try again.'));
        return $this->redirect($this->referer());
    }
}
