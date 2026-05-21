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
 * @property \App\Controller\Component\PaymentComponent $Payment
 */
class BookingsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Payment');
        $this->Authentication->allowUnauthenticated(['confirm', 'paymentSuccess']);
    }

    public function index()
    {
        $this->requireAdmin();

        $query = $this->Bookings->find()->contain([
            'Users',
            'FlightBookings' => ['FlightBookingFlights'],
            'HotelBookings' => ['Hotels'],
        ]);

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query = $query->where([
                'OR' => [
                    'Users.first_name LIKE' => '%' . $search . '%',
                    'Users.last_name LIKE' => '%' . $search . '%',
                    'Users.email LIKE' => '%' . $search . '%',
                    'Bookings.status LIKE' => '%' . $search . '%',
                ]
            ]);
        }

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

        if (!in_array($status, ['paid', 'unpaid'], true)) {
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
                'FlightBookings'  => ['FlightBookingFlights'],
                'HotelBookings'   => ['Hotels'],
                'PackageBookings' => ['Packages'],
            ],
        ]);

        // Ownership guard — admins bypass
        if (!$user || ($user->roles !== 'admin' && $booking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this booking.');
        }

        $this->set(compact('booking'));
    }


    /**
     * Remove a single selection (flight, hotel, or package) from the session
     * and redirect back to the confirm page.
     *
     * POST /bookings/remove-selection/flight
     * POST /bookings/remove-selection/hotel
     * POST /bookings/remove-selection/package
     *
     * @param string $type  'flight' | 'hotel' | 'package'
     */
    public function removeSelection(string $type = ''): \Cake\Http\Response
    {
        $this->request->allowMethod(['post']);

        $session = $this->request->getSession();

        switch ($type) {
            case 'flight':
                $session->delete('FlightSelection');
                break;

            case 'hotel':
                $session->delete('HotelSelection');
                break;

            case 'flighthotel':
                $session->delete('FlightSelection');
                $session->delete('HotelSelection');
                break;

            case 'package':
                $session->delete('PackageSelection');
                break;

            default:
                $this->Flash->error('Unknown selection type.');
                return $this->redirect(['action' => 'confirm']);
        }

        // If nothing is left in the session, send the user home
        $hasAnything = $session->read('FlightSelection')
                    || $session->read('HotelSelection')
                    || $session->read('PackageSelection');

        if (!$hasAnything) {
            $this->Flash->warning('Your booking is now empty. Please start a new search.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        return $this->redirect(['action' => 'confirm']);
    }



    /**
     * Submit unified booking information — routes to appropriate controller based on selection.
     *
     * @return \Cake\Http\Response Redirect to appropriate booking submission endpoint
     */
    public function submitInformation()
    {
        $session = $this->request->getSession();
        $flightSelection = $session->read('FlightSelection');
        $hotelSelection = $session->read('HotelSelection');
        $packageSelection = $session->read('PackageSelection');

        \Cake\Log\Log::debug('BookingsController::submitInformation() called', [
            'flightSelection' => $flightSelection ? 'EXISTS' : 'MISSING',
            'hotelSelection' => $hotelSelection ? 'EXISTS' : 'MISSING',
            'packageSelection' => $packageSelection ? 'EXISTS' : 'MISSING',
        ]);

        // Store form data in session before routing
        $formData = $this->request->getData();

        // Package booking
        if ($packageSelection && !$flightSelection && !$hotelSelection) {
            $this->_submitPackageBooking($formData);
            return;
        }

        // Flight or flight+hotel bookings
        if ($flightSelection) {
            $session->write('FlightBookingFormData', $formData);
            \Cake\Log\Log::debug('Redirecting to FlightBookings/submitFromSession');
            return $this->redirect(['controller' => 'FlightBookings', 'action' => 'submitFromSession']);
        }

        // Hotel-only
        if ($hotelSelection) {
            $session->write('HotelBookingFormData', $formData);
            \Cake\Log\Log::debug('Redirecting to HotelBookings/submitFromSession');
            return $this->redirect(['controller' => 'HotelBookings', 'action' => 'submitFromSession']);
        }

        $this->Flash->error('No booking selection found. Please start again.');
        return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
    }

    /**
     * Create a package booking and redirect to Stripe payment.
     */
    private function _submitPackageBooking($formData)
    {
        $session = $this->request->getSession();
        $packageSelection = $session->read('PackageSelection');

        $packagesTable = $this->fetchTable('Packages');
        $package = $packagesTable->find()
            ->contain([
                'PackageFlights' => ['Flights'],
                'PackageHotels' => ['Hotels'],
                'PackageItems' => ['Items'],
            ])
            ->where(['Packages.id' => $packageSelection['package_id']])
            ->first();

        if (!$package) {
            $this->Flash->error('Package not found.');
            $session->delete('PackageSelection');
            return $this->redirect(['controller' => 'Packages', 'action' => 'index']);
        }

        // Auto-calculate check-in from earliest flight departure
        $checkInDate = null;
        $checkOutDate = null;
        if (!empty($package->package_flights)) {
            $departureTimes = [];
            $arrivalTimes = [];
            foreach ($package->package_flights as $pf) {
                if ($pf->flight && $pf->flight->departure_time) {
                    $departureTimes[] = $pf->flight->departure_time;
                }
                if ($pf->flight && $pf->flight->arrival_time) {
                    $arrivalTimes[] = $pf->flight->arrival_time;
                }
            }
            if (!empty($departureTimes)) {
                usort($departureTimes, fn($a, $b) => $a <=> $b);
                $checkInDate = $departureTimes[0]->format('Y-m-d');
            }
            if (!empty($arrivalTimes)) {
                usort($arrivalTimes, fn($a, $b) => $a <=> $b);
                $checkOutDate = $arrivalTimes[count($arrivalTimes) - 1]->format('Y-m-d');
            }
        }

        // Create booking
        $bookingsTable = $this->Bookings;
        $booking = $bookingsTable->newEmptyEntity();

        $booking->user_id          = $this->request->getAttribute('identity')?->get('id') ?? null;
        $booking->first_name       = $formData['first_name'] ?? '';
        $booking->last_name        = $formData['last_name'] ?? '';
        $booking->email            = $formData['email'] ?? '';
        $booking->phone            = $formData['phone'] ?? '';
        $booking->status           = 'unpaid';
        $booking->date             = date('Y-m-d H:i:s');
        $booking->special_requests = $formData['special_requests'] ?? null;

        $connection = $bookingsTable->getConnection();
        $connection->transactional(function () use ($bookingsTable, $booking, $package, $formData, $checkInDate, $checkOutDate) {
            if (!$bookingsTable->save($booking)) {
                throw new \Exception('Failed to create booking');
            }

            // Create PackageBooking record
            $packageBookingsTable = $this->fetchTable('PackageBookings');
            $packageBooking = $packageBookingsTable->newEmptyEntity();
            $packageBooking->booking_id = $booking->id;
            $packageBooking->package_id = $package->id;
            $packageBooking->check_in_date = $checkInDate ?? date('Y-m-d');
            $packageBooking->check_out_date = $checkOutDate ?? date('Y-m-d');
            $packageBooking->number_of_passengers = (int)($formData['passengers'] ?? 1);
            $packageBooking->price = (float)$package->base_price;

            if (!$packageBookingsTable->save($packageBooking)) {
                throw new \Exception('Failed to create booking package');
            }
        });

        $session->delete('PackageSelection');

        // Redirect to Stripe Checkout
        $passengers = (int)($formData['passengers'] ?? 1);
        $packageData = [
            'id' => $package->id,
            'name' => $package->name,
            'base_price' => $package->base_price,
        ];

        $checkoutUrl = $this->Payment->createPackageCheckoutSession(
            $booking->id,
            $packageData,
            $passengers,
            $formData['email'] ?? null
        );

        if ($checkoutUrl) {
            return $this->redirect($checkoutUrl);
        }

        // Stripe failed — fall back to confirmation so the booking isn't lost
        $this->Flash->warning('Payment could not be initiated right now. Your booking has been saved — our team will be in touch.');
        return $this->redirect(['action' => 'view', $booking->id]);
    }

    /**
     * Confirm — unified review page shown after any selection (flight, hotel, or both).
     *
     * Reads FlightSelection and/or HotelSelection from the session and displays a
     * single summary before the user proceeds to fill in their details.
     */
    public function confirm()
    {
        $session         = $this->request->getSession();
        $flightSelection = $session->read('FlightSelection');
        $hotelSelection  = $session->read('HotelSelection');
        $packageId       = $this->request->getQuery('package_id');

        // Handle package booking from Packages/view
        if ($packageId) {
            $session->write('PackageSelection', ['package_id' => $packageId]);
        }

        $packageSelection = $session->read('PackageSelection');

        if (!$flightSelection && !$hotelSelection && !$packageSelection) {
            $this->Flash->error('No booking selection found. Please start again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // --- Flight data ---
        $selectedOutboundFlight = null;
        $selectedReturnFlight   = null;
        $roundTrip              = false;
        $passengers             = 1;
        $seatType               = null;
        $selectionIncomplete    = false;

        if ($flightSelection) {
            $flightsTable        = $this->fetchTable('Flights');
            $passengers          = (int)($flightSelection['passengers'] ?? 1);
            $roundTrip           = (bool)($flightSelection['round_trip'] ?? false);
            $seatType            = $flightSelection['seat_type'] ?? null;
            $selectionIncomplete = (bool)($flightSelection['selection_incomplete'] ?? false);

            $selectedOutboundFlight = $flightsTable->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where(['Flights.id' => $flightSelection['selected_outbound_id']])
                ->first();

            if (!$selectedOutboundFlight) {
                $this->Flash->error('Flight selection is no longer available. Please start again.');
                $session->delete('FlightSelection');
                return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
            }

            if ($roundTrip && !empty($flightSelection['selected_return_id'])) {
                $selectedReturnFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where(['Flights.id' => $flightSelection['selected_return_id']])
                    ->first();
            }
        }

        // --- Hotel data ---
        $hotel    = null;
        $checkIn  = null;
        $checkOut = null;
        $guests   = 1;

        if ($hotelSelection) {
            $hotel = $this->fetchTable('Hotels')
                ->find()
                ->contain(['Countries'])
                ->where(['Hotels.id' => $hotelSelection['hotel_id']])
                ->first();

            if (!$hotel) {
                $this->Flash->error('Hotel selection is no longer available. Please start again.');
                $session->delete('HotelSelection');
                return $this->redirect(['controller' => 'Hotels', 'action' => 'search']);
            }

            $checkIn  = $hotelSelection['check_in_date'];
            $checkOut = $hotelSelection['check_out_date'];
            $guests   = (int)($hotelSelection['guests'] ?? 1);
        }

        // Load package data if package is selected
        $package = null;
        if ($packageSelection) {
            $packagesTable = $this->fetchTable('Packages');
            $package = $packagesTable->find()
                ->contain([
                    'PackageFlights' => ['Flights' => ['Airlines', 'DepartureAirports', 'ArrivalAirports']],
                    'PackageHotels' => ['Hotels'],
                    'PackageItems' => ['Items'],
                ])
                ->where(['Packages.id' => $packageSelection['package_id']])
                ->first();

            if (!$package) {
                $this->Flash->error('Package is no longer available. Please start again.');
                $session->delete('PackageSelection');
                return $this->redirect(['controller' => 'Packages', 'action' => 'index']);
            }
        }

        $this->set(compact(
            'selectedOutboundFlight',
            'selectedReturnFlight',
            'roundTrip',
            'passengers',
            'seatType',
            'selectionIncomplete',
            'hotel',
            'checkIn',
            'checkOut',
            'guests',
            'flightSelection',
            'hotelSelection',
            'package',
            'packageSelection'
        ));
    }

    /**
     * Information — unified booking information form for both flight and hotel selections.
     *
     * Handles both flight-only, hotel-only, and combined booking information collection.
     */
    public function information()
    {
        $session = $this->request->getSession();
        $flightSelection = $session->read('FlightSelection');
        $hotelSelection = $session->read('HotelSelection');
        $packageSelection = $session->read('PackageSelection');

        // Debug: log session state
        \Cake\Log\Log::debug('BookingsController::information() called', [
            'flightSelection' => $flightSelection ? 'EXISTS' : 'MISSING',
            'hotelSelection' => $hotelSelection ? 'EXISTS' : 'MISSING',
            'packageSelection' => $packageSelection ? 'EXISTS' : 'MISSING',
            'sessionData' => $session->read(),
        ]);

        if (!$flightSelection && !$hotelSelection && !$packageSelection) {
            $this->Flash->error('No booking selection found. Please start again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Catches users who navigate directly to /bookings/information to bypass the confirm screen.
        if ($packageSelection && ($flightSelection || $hotelSelection)) {
            $this->Flash->error('Packages cannot be booked alongside individual flights or hotels. Please remove the conflicting item before continuing.');
            return $this->redirect(['action' => 'confirm']);
        }

        // Load flight data if flight is selected
        $selectedOutboundFlight = null;
        $selectedReturnFlight = null;
        $passengers = 0;
        $roundTrip = false;

        if ($flightSelection) {
            $flightsTable = $this->fetchTable('Flights');
            $passengers = $flightSelection['passengers'] ?? 1;
            $roundTrip = $flightSelection['round_trip'] ?? false;

            $selectedOutboundFlight = $flightsTable->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where(['Flights.id' => $flightSelection['selected_outbound_id']])
                ->first();

            if ($roundTrip && !empty($flightSelection['selected_return_id'])) {
                $selectedReturnFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where(['Flights.id' => $flightSelection['selected_return_id']])
                    ->first();
            }

            if (!$selectedOutboundFlight) {
                $this->Flash->error('Flight selection is no longer available. Please start again.');
                $session->delete('FlightSelection');
                return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
            }
        }

        // Load hotel data if hotel is selected
        $hotel = null;
        $checkIn = null;
        $checkOut = null;
        $guests = 1;
        $roomType = null;

        if ($hotelSelection) {
            $hotelsTable = $this->fetchTable('Hotels');
            $hotel = $hotelsTable->find()
                ->contain(['Countries'])
                ->where(['Hotels.id' => $hotelSelection['hotel_id']])
                ->first();

            if (!$hotel) {
                $this->Flash->error('Hotel selection is no longer available. Please start again.');
                $session->delete('HotelSelection');
                return $this->redirect(['controller' => 'Hotels', 'action' => 'search']);
            }

            $checkIn = $hotelSelection['check_in_date'];
            $checkOut = $hotelSelection['check_out_date'];
            $guests = $hotelSelection['guests'] ?? 1;
        }

        // Load package data if package is selected
        $package = null;
        if ($packageSelection) {
            $packagesTable = $this->fetchTable('Packages');
            $package = $packagesTable->find()
                ->contain([
                    'PackageFlights' => ['Flights' => ['Airlines', 'DepartureAirports', 'ArrivalAirports']],
                    'PackageHotels' => ['Hotels'],
                    'PackageItems' => ['Items'],
                ])
                ->where(['Packages.id' => $packageSelection['package_id']])
                ->first();

            if (!$package) {
                $this->Flash->error('Package is no longer available. Please start again.');
                $session->delete('PackageSelection');
                return $this->redirect(['controller' => 'Packages', 'action' => 'index']);
            }
        }

        // Get logged-in user data for autofill
        $loggedInUser = [];
        if ($this->Authentication->getIdentity()) {
            $usersTable = $this->fetchTable('Users');
            $user = $usersTable->get($this->Authentication->getIdentity()->get('id'));
            $loggedInUser = [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
                'phone_number' => $user->phone_number ?? '',
                'date_of_birth' => $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '',
                'gender' => $user->gender ?? '',
            ];
        }

        // Recover form data if validation failed
        $session = $this->request->getSession();
        $formData = $flightSelection ? $session->consume('FlightBookingFormData') : $session->consume('HotelBookingFormData');

        if ($formData) {
            $this->request = $this->request->withParsedBody($formData);
            $roomType = $formData['room_type'] ?? null;
        }

        $this->set(compact(
            'selectedOutboundFlight',
            'selectedReturnFlight',
            'roundTrip',
            'passengers',
            'hotel',
            'checkIn',
            'checkOut',
            'guests',
            'roomType',
            'loggedInUser',
            'package',
            'packageSelection'
        ));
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
                'PackageBookings' => ['Packages'],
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
                'PackageBookings' => ['Packages'],
            ])
            ->orderBy(['Bookings.date' => 'DESC']);

        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $searchLower = strtolower(trim($search));
            $query = $query->where([
                'Bookings.status LIKE' => '%' . $search . '%',
            ]);
        }

        $this->set('bookings', $this->paginate($query));
        $this->set('search', $search ?? '');
    }

    /**
     * Handles Stripe's redirect back after a successful payment.
     *
     * Verifies the session with Stripe, marks the booking as 'paid',
     * then renders the payment success view.
     *
     * @param string|null $id Booking id (passed in the success URL).
     * @return \Cake\Http\Response|null|void
     */
    public function paymentSuccess($id = null, $stripeSessionId = null)
    {
        $user      = $this->request->getAttribute('identity');
        $sessionId = $stripeSessionId ?? $this->request->getQuery('session_id'); // fallback for local

        if (empty($sessionId)) {
            $this->Flash->error('Invalid payment session.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $booking = $this->Bookings->get($id, [
            'contain' => [
                'Users',
                'BookingPassengers',
                'FlightBookings' => ['FlightBookingFlights'],
                'HotelBookings'  => ['Hotels'],
                'PackageBookings' => ['Packages'],
            ],
        ]);

        // Only the booking owner (or an admin) may land here
        if (!$user || ($user->roles !== 'admin' && $booking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to view this page.');
        }

        $stripeSession = $this->Payment->getStripeSession($sessionId);

        if (!$stripeSession || $stripeSession->payment_status !== 'paid') {
            $this->Flash->error('Payment could not be verified. Please contact us if you were charged.');
            return $this->redirect(['action' => 'view', $id]);
        }

        // Mark booking as paid (idempotent — safe to hit twice if user refreshes)
    if ($booking->status !== 'paid') {
        $booking->status = 'paid';
        $this->Bookings->save($booking);

        // Send confirmation email using template
        try {
            $mailer = new \Cake\Mailer\Mailer('default');
            $mailer
                ->setTo($booking->email)
                ->setFrom(\Cake\Core\Configure::read('EnquiryMail.from'))
                ->setSubject('Booking Confirmation #' . $booking->id)
                ->setViewVars(['booking' => $booking])
                ->viewBuilder()
                    ->setTemplate('booking_confirmation')
                    ->setLayout('default');
            $mailer->deliver();
        } catch (\Exception $e) {
            \Cake\Log\Log::error('Confirmation email failed: ' . $e->getMessage());
        }
    }

        $this->Flash->success('Payment successful! Your booking is confirmed.');
        $this->set(compact('booking'));
        // renders templates/Bookings/payment_success.php
    }
}
