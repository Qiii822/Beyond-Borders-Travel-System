<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

/**
 * Bookings Controller
 *
 * Owns the unified booking record.  Flight-specific and hotel-specific details
 * are children (FlightBookings, HotelBookings).  Passengers are also children.
 *
 * Customer-facing routes:
 *   /bookings/my-bookings   – paginated list of the logged-in user's bookings
 *   /bookings/view/:id      – full detail for one booking (all child types)
 *
 * Admin routes (existing):
 *   /bookings               – index
 *   /bookings/view/:id      – same detail view, no ownership guard for admins
 *
 * @property \App\Model\Table\BookingsTable $Bookings
 */
class BookingsController extends AppController
{
    public function index()
    {
        $this->requireAdmin();

        $query = $this->Bookings->find()->contain([
            'Users',
            'FlightBookings' => ['FlightBookingFlights'],
            'HotelBookings' => ['Hotels'],
        ]);
        $bookings = $this->paginate($query);

        $this->set(compact('bookings'));
    }

    public function add()
    {
        $this->requireAdmin();

        $booking = $this->Bookings->newEmptyEntity();
        if ($this->request->is('post')) {
            $booking = $this->Bookings->patchEntity($booking, $this->request->getData());
            if ($this->Bookings->save($booking)) {
                $this->Flash->success(__('The booking has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The booking could not be saved. Please try again.'));
        }
        $users = $this->Bookings->Users->find('list', limit: 200)->all();
        $this->set(compact('booking', 'users'));
    }

    public function edit($id = null)
    {
        return $this->redirect(['action' => 'manage', $id]);
    }

    public function manage($id = null)
    {
        $this->requireAdmin();

        $booking = $this->Bookings->get($id, [
            'contain' => [
                'Users',
                'FlightBookings' => ['FlightBookingFlights'],
                'HotelBookings' => ['Hotels'],
                'BookingPassengers',
            ],
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $booking = $this->Bookings->patchEntity($booking, $this->request->getData(), [
                'associated' => ['FlightBookings', 'HotelBookings', 'BookingPassengers'],
            ]);
            if ($this->Bookings->save($booking, ['associated' => ['FlightBookings', 'HotelBookings', 'BookingPassengers']])) {
                $this->Flash->success(__('The booking has been saved.'));
                return $this->redirect(['action' => 'manage', $booking->id]);
            }
            $this->Flash->error(__('The booking could not be saved. Please try again.'));
        }

        $users = $this->Bookings->Users->find('list', limit: 200)->all();
        $hotels = \Cake\ORM\TableRegistry::getTableLocator()
            ->get('Hotels')
            ->find('list', limit: 200)
            ->all();
        $this->set(compact('booking', 'users', 'hotels'));
    }

    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $this->requireAdmin();

        $booking = $this->Bookings->get($id);
        if ($this->Bookings->delete($booking)) {
            $this->Flash->success(__('The booking has been deleted.'));
        } else {
            $this->Flash->error(__('The booking could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function removeFlightBooking($id = null)
    {
        $this->request->allowMethod(['post']);
        $this->requireAdmin();

        $flightBookingsTable = $this->fetchTable('FlightBookings');
        $flightBooking = $flightBookingsTable->get($id, [
            'contain' => ['Bookings' => ['FlightBookings', 'HotelBookings']],
        ]);
        $booking = $flightBooking->booking;

        if ($flightBookingsTable->delete($flightBooking)) {
            $remainingFlights = count($booking->flight_bookings) - 1;
            $remainingHotels = count($booking->hotel_bookings);

            if ($remainingFlights <= 0 && $remainingHotels === 0) {
                if ($this->Bookings->delete($booking)) {
                    $this->Flash->success(__('The flight was removed and the booking was deleted because it contained no remaining items.'));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('The flight was removed, but the booking could not be deleted.'));
                return $this->redirect(['action' => 'manage', $booking->id]);
            }

            $this->Flash->success(__('The flight has been removed from the booking.'));
        } else {
            $this->Flash->error(__('The flight could not be removed. Please try again.'));
        }

        return $this->redirect(['action' => 'manage', $booking->id]);
    }

    public function removeHotelBooking($id = null)
    {
        $this->request->allowMethod(['post']);
        $this->requireAdmin();

        $hotelBookingsTable = $this->fetchTable('HotelBookings');
        $hotelBooking = $hotelBookingsTable->get($id, [
            'contain' => ['Bookings' => ['FlightBookings', 'HotelBookings']],
        ]);
        $booking = $hotelBooking->booking;

        if ($hotelBookingsTable->delete($hotelBooking)) {
            $remainingFlights = count($booking->flight_bookings);
            $remainingHotels = count($booking->hotel_bookings) - 1;

            if ($remainingFlights === 0 && $remainingHotels <= 0) {
                if ($this->Bookings->delete($booking)) {
                    $this->Flash->success(__('The hotel was removed and the booking was deleted because it contained no remaining items.'));
                    return $this->redirect(['action' => 'index']);
                }
                $this->Flash->error(__('The hotel was removed, but the booking could not be deleted.'));
                return $this->redirect(['action' => 'manage', $booking->id]);
            }

            $this->Flash->success(__('The hotel has been removed from the booking.'));
        } else {
            $this->Flash->error(__('The hotel could not be removed. Please try again.'));
        }

        return $this->redirect(['action' => 'manage', $booking->id]);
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

        $booking = $this->Bookings->get($id);
        $booking->status = $status;

        if ($this->Bookings->save($booking)) {
            $this->Flash->success(__('Booking status has been updated.'));
        } else {
            $this->Flash->error(__('The status could not be updated. Please try again.'));
        }

        return $this->redirect(['action' => 'manage', $id]);
    }

    /**
     * View a single booking with all child details eagerly loaded.
     *
     * Admins may view any booking.
     * Customers may only view their own.
     */
    public function view($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $booking = $this->Bookings->get($id, [
            'contain' => [
                'Users',
                'BookingPassengers',
                'FlightBookings' => ['FlightBookingFlights'],
                'HotelBookings'  => ['Hotels'],
            ],
        ]);

        // Ownership guard — admins bypass
        if (!$user || ($user->roles !== 'admin' && $booking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this booking.');
        }

        $this->set(compact('booking'));
    }

    /**
     * Confirmation — unified booking confirmation page shown after submission.
     */
    public function confirmation($id = null)
    {
        $user = $this->request->getAttribute('identity');

        $booking = $this->Bookings->get($id, [
            'contain' => [
                'Users',
                'BookingPassengers',
                'FlightBookings' => ['FlightBookingFlights'],
                'HotelBookings'  => ['Hotels'],
            ],
        ]);

        if (!$user || ($user->roles !== 'admin' && $booking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this booking.');
        }

        $this->set(compact('booking'));
    }

    /**
     * My Bookings — paginated list of the current user's unified bookings.
     *
     */
    public function myBookings()
    {
        $user = $this->request->getAttribute('identity');

        $query = $this->Bookings
            ->find()
            ->where(['Bookings.user_id' => $user->id])
            ->contain([
                'FlightBookings' => ['FlightBookingFlights'],
                'HotelBookings'  => ['Hotels'],
            ])
            ->order(['Bookings.date' => 'DESC']);

        $this->set('bookings', $this->paginate($query));
    }
}
