<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\BadRequestException;
use DateTimeImmutable;

class FlightsController extends AppController
{

    public function index()
    {
        return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
    }

    public function initialize(): void
    {
        parent::initialize();

        // Load Turnstile component for CAPTCHA
        $this->loadComponent('Turnstile');

        $this->Authentication->allowUnauthenticated(['search', 'results', 'confirm', 'airportSuggestions']);
    }

    private function _parseAirportCode(string $value): string
    {
        if (preg_match('/\(([A-Z]{3})\)$/', strtoupper(trim($value)), $matches)) {
            return $matches[1];
        }

        return '';
    }

    private function _parseAndValidateAirports(string $from, string $to): array
    {
        $airports = $this->fetchTable('Airports');
        $fromCode = $this->_parseAirportCode($from);
        $toCode = $this->_parseAirportCode($to);

        $fromAirport = $airports->find()
            ->where(['OR' => [
                'code' => $fromCode ?: strtoupper(trim($from)),
                'name LIKE' => '%' . trim($from) . '%',
                'city LIKE' => '%' . trim($from) . '%',
            ]])
            ->first();

        $toAirport = $airports->find()
            ->where(['OR' => [
                'code' => $toCode ?: strtoupper(trim($to)),
                'name LIKE' => '%' . trim($to) . '%',
                'city LIKE' => '%' . trim($to) . '%',
            ]])
            ->first();

        return [$fromAirport, $toAirport, $fromCode, $toCode];
    }

    private function _isValidRoundTripDates(string $departureDate, string $returnDate): bool
    {
        $departure = DateTimeImmutable::createFromFormat('Y-m-d', $departureDate);
        $return = DateTimeImmutable::createFromFormat('Y-m-d', $returnDate);

        if (!$departure || !$return) {
            return false;
        }

        return $return > $departure;
    }

    public function results()
    {
        // Get search criteria from session instead of URL parameters
        $searchCriteria = $this->request->getSession()->read('FlightSearch');

        if (!$searchCriteria) {
            $this->Flash->error('Search criteria not found. Please start a new search.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Extract search criteria from session
        $from = $searchCriteria['from'];
        $to = $searchCriteria['to'];
        $fromCode = $searchCriteria['from_code'];
        $toCode = $searchCriteria['to_code'];
        $departure_date = $searchCriteria['depart'];
        $return_date = $searchCriteria['return-date'];
        $airline_id = $searchCriteria['airline_id'];
        $seat_type = $searchCriteria['seat_type'];
        $max_price = $searchCriteria['max_price'];
        $passengers = $searchCriteria['passengers'];
        $trip_type = $searchCriteria['trip_type'];

        // Get step and selections from URL (these can be manipulated but we'll validate them)
        $query = $this->request->getQuery();
        $selectedOutboundId = $query['selected_outbound'] ?? null;
        $selectedReturnId = $query['selected_return'] ?? null;
        $step = $query['step'] ?? 'departure';

        $invalidMessage = '';

        [$fromAirport, $toAirport] = $this->_parseAndValidateAirports($from, $to);

        $roundTrip = $trip_type === 'return';

        if (!$fromAirport || !$toAirport) {
            $invalidMessage = 'Invalid airport selection. Please start a new search.';
        }

        if ($invalidMessage === '' && $roundTrip && !empty($departure_date) && !empty($return_date) && !$this->_isValidRoundTripDates($departure_date, $return_date)) {
            $invalidMessage = 'Return date must be after the departure date.';
        }

        if (!in_array($step, ['departure', 'return', 'review'], true)) {
            $step = 'departure';
        }
        if ($step === 'return' && (empty($selectedOutboundId) || !$roundTrip)) {
            $step = 'departure';
        }
        if ($step === 'review' && (empty($selectedOutboundId) || ($roundTrip && empty($selectedReturnId)))) {
            $step = 'departure';
        }

        $flightsTable = $this->fetchTable('Flights');

        $outboundFlights = $flightsTable->find()->where(['1 = 0'])->all();
        $returnFlights = $flightsTable->find()->where(['1 = 0'])->all();
        $selectedOutboundFlight = null;
        $selectedReturnFlight = null;

        if ($invalidMessage === '') {
            $outboundQuery = $flightsTable->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where([
                    'departure_airport_id' => $fromAirport->id,
                    'arrival_airport_id' => $toAirport->id,
                ]);

            if (!empty($departure_date)) {
                $departureStart = $departure_date . ' 00:00:00';
                $departureEnd = $departure_date . ' 23:59:59';
                $outboundQuery->andWhere([
                    'departure_time >=' => $departureStart,
                    'departure_time <=' => $departureEnd,
                ]);
            }

            if (!empty($airline_id)) {
                $outboundQuery->andWhere(['airline_id' => $airline_id]);
            }

            if (!empty($max_price)) {
                $outboundQuery->andWhere(['price <=' => $max_price]);
            }

            $outboundFlights = $outboundQuery->order(['departure_time' => 'ASC'])->all();

            if ($roundTrip) {
                $returnQuery = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where([
                        'departure_airport_id' => $toAirport->id,
                        'arrival_airport_id' => $fromAirport->id,
                    ]);

                if (!empty($return_date)) {
                    $returnStart = $return_date . ' 00:00:00';
                    $returnEnd = $return_date . ' 23:59:59';
                    $returnQuery->andWhere([
                        'departure_time >=' => $returnStart,
                        'departure_time <=' => $returnEnd,
                    ]);
                }

                if (!empty($airline_id)) {
                    $returnQuery->andWhere(['airline_id' => $airline_id]);
                }

                if (!empty($max_price)) {
                    $returnQuery->andWhere(['price <=' => $max_price]);
                }

                $returnFlights = $returnQuery->order(['departure_time' => 'ASC'])->all();
            }

            // Validate selected flights against search criteria
            if (!empty($selectedOutboundId)) {
                $selectedOutboundFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where([
                        'Flights.id' => $selectedOutboundId,
                        'departure_airport_id' => $fromAirport->id,
                        'arrival_airport_id' => $toAirport->id,
                    ])
                    ->first();

                if (!$selectedOutboundFlight) {
                    $invalidMessage = 'Selected outbound flight is not valid for this search.';
                    $selectedOutboundId = null;
                    $step = 'departure';
                }
            }

            if ($roundTrip && !empty($selectedReturnId)) {
                $selectedReturnFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where([
                        'Flights.id' => $selectedReturnId,
                        'departure_airport_id' => $toAirport->id,
                        'arrival_airport_id' => $fromAirport->id,
                    ])
                    ->first();

                if (!$selectedReturnFlight) {
                    $invalidMessage = 'Selected return flight is not valid for this search.';
                    $selectedReturnId = null;
                    $step = 'departure';
                }

                if ($selectedOutboundFlight && $selectedReturnFlight) {
                    $outboundDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedOutboundFlight->departure_time->format('Y-m-d H:i:s'));
                    $returnDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedReturnFlight->departure_time->format('Y-m-d H:i:s'));
                    if (!$outboundDeparture || !$returnDeparture || $returnDeparture <= $outboundDeparture) {
                        $invalidMessage = 'Selected return flight must depart after the selected outbound flight.';
                        $selectedReturnFlight = null;
                        $selectedReturnId = null;
                        $step = 'departure';
                    }
                }
            }
        }

        $airlineOptions = $this->fetchTable('Airlines')
            ->find('list', [
                'keyField' => 'id',
                'valueField' => 'name',
            ])
            ->order(['name' => 'ASC'])
            ->toArray();

        $maxPriceData = $flightsTable->find()
            ->select(['max_price' => $flightsTable->find()->func()->max('price')])
            ->enableHydration(false)
            ->first();
        $priceScale = $maxPriceData['max_price'] ?? 1500;

        $airports = $this->fetchTable('Airports');
        $airportOptions = $airports
            ->find()
            ->select(['id', 'name', 'city', 'code'])
            ->order(['city' => 'ASC', 'name' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->combine('code', function ($row) {
                return trim($row['city'] . ' - ' . $row['name'] . ' (' . $row['code'] . ')');
            })
            ->toArray();

        $from_label = $airportOptions[$fromCode] ?? $from;
        $to_label = $airportOptions[$toCode] ?? $to;

        $searchQueryParams = [
            'from' => $from,
            'to' => $to,
            'depart' => $departure_date,
            'return-date' => $return_date,
            'airline_id' => $airline_id,
            'seat_type' => $seat_type,
            'passengers' => $passengers,
            'max_price' => $max_price,
            'trip_type' => $trip_type,
        ];

        $this->set(compact(
            'outboundFlights',
            'returnFlights',
            'from',
            'to',
            'from_label',
            'to_label',
            'departure_date',
            'return_date',
            'seat_type',
            'passengers',
            'airline_id',
            'max_price',
            'airportOptions',
            'airlineOptions',
            'priceScale',
            'invalidMessage',
            'selectedOutboundId',
            'selectedReturnId',
            'selectedOutboundFlight',
            'selectedReturnFlight',
            'roundTrip',
            'step',
            'searchQueryParams',
            'trip_type'
        ));
    }

    public function search()
    {
        $query = $this->request->getQuery();
        $from = $query['from'] ?? $query['from_label'] ?? '';
        $to = $query['to'] ?? $query['to_label'] ?? '';

        // If from/to are empty but labels are provided, use the labels
        if (empty($from) && !empty($query['from_label'])) {
            $from = $query['from_label'];
        }
        if (empty($to) && !empty($query['to_label'])) {
            $to = $query['to_label'];
        }

        if (empty($from) || empty($to)) {
            $this->Flash->error('Please select both departure and arrival airports.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home', '?' => $query]);
        }

        $depart = $query['depart'] ?? '';
        $trip_type = $query['trip_type'] ?? 'return';

        if (empty($depart)) {
            $this->Flash->error('Please select a departure date.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home', '?' => $query]);
        }

        if ($trip_type === 'return' && empty($query['return-date'])) {
            $this->Flash->error('Please select a return date for your round trip.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home', '?' => $query]);
        }

        if ($trip_type === 'return' && !empty($depart) && !empty($query['return-date']) && !$this->_isValidRoundTripDates($depart, $query['return-date'])) {
            $this->Flash->error('Return date must be after the departure date.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home', '?' => $query]);
        }

        [$fromAirport, $toAirport, $fromCode, $toCode] = $this->_parseAndValidateAirports($from, $to);

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Invalid departure or arrival airport selection. Please choose an airport from the suggestions.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Store validated search criteria in session for security
        $searchCriteria = [
            'from' => $from,
            'to' => $to,
            'from_code' => $fromCode,
            'to_code' => $toCode,
            'depart' => $depart,
            'return-date' => $query['return-date'] ?? '',
            'airline_id' => $query['airline_id'] ?? '',
            'seat_type' => $query['seat_type'] ?? '',
            'passengers' => $query['passengers'] ?? '1',
            'max_price' => $query['max_price'] ?? '',
            'trip_type' => $trip_type,
        ];

        $this->request->getSession()->write('FlightSearch', $searchCriteria);

        return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
    }

    public function confirm()
    {
        // Get search criteria from session
        $searchCriteria = $this->request->getSession()->read('FlightSearch');

        if (!$searchCriteria) {
            $this->Flash->error('Search criteria not found. Please start a new search.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Get selected flights from URL parameters (these will be validated)
        $query = $this->request->getQuery();
        $selectedOutboundId = $query['selected_outbound'] ?? null;
        $selectedReturnId = $query['selected_return'] ?? null;

        // Extract search criteria from session
        $from = $searchCriteria['from'];
        $to = $searchCriteria['to'];
        $fromCode = $searchCriteria['from_code'];
        $toCode = $searchCriteria['to_code'];
        $departure_date = $searchCriteria['depart'];
        $return_date = $searchCriteria['return-date'];
        $airline_id = $searchCriteria['airline_id'];
        $seat_type = $searchCriteria['seat_type'];
        $passengers = $searchCriteria['passengers'];
        $max_price = $searchCriteria['max_price'];
        $trip_type = $searchCriteria['trip_type'];

        if (empty($selectedOutboundId)) {
            $this->Flash->error('Please select at least an outbound flight before confirming.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
        }

        [$fromAirport, $toAirport] = $this->_parseAndValidateAirports($from, $to);

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Airport selection is no longer valid. Please start a new search.');
            $this->request->getSession()->delete('FlightSearch');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $flightsTable = $this->fetchTable('Flights');
        $roundTrip = $trip_type === 'return';

        $selectedOutboundFlight = $flightsTable->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->where([
                'Flights.id' => $selectedOutboundId,
                'departure_airport_id' => $fromAirport->id,
                'arrival_airport_id' => $toAirport->id,
            ])
            ->first();

        if (!$selectedOutboundFlight) {
            $this->Flash->error('Outbound flight selection is invalid. Please choose a different flight.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
        }

        $selectedReturnFlight = null;
        $selectionIncomplete = false;
        if ($roundTrip) {
            if (empty($selectedReturnId)) {
                $selectionIncomplete = true;
            } else {
                $selectedReturnFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where([
                        'Flights.id' => $selectedReturnId,
                        'departure_airport_id' => $toAirport->id,
                        'arrival_airport_id' => $fromAirport->id,
                    ])
                    ->first();

                if (!$selectedReturnFlight) {
                    $this->Flash->error('Return flight selection is invalid. Please choose a different return flight.');
                    return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
                }

                $outboundDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedOutboundFlight->departure_time->format('Y-m-d H:i:s'));
                $returnDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedReturnFlight->departure_time->format('Y-m-d H:i:s'));
                if (!$outboundDeparture || !$returnDeparture || $returnDeparture <= $outboundDeparture) {
                    $this->Flash->error('Return flight must depart after the selected outbound flight.');
                    return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
                }
            }
        }

        // Store validated flight selection in session to prevent URL manipulation
        $flightSelection = [
            'from' => $from,
            'to' => $to,
            'from_code' => $fromCode,
            'to_code' => $toCode,
            'departure_date' => $departure_date,
            'return_date' => $return_date,
            'airline_id' => $airline_id,
            'seat_type' => $seat_type,
            'passengers' => $passengers,
            'max_price' => $max_price,
            'selected_outbound_id' => $selectedOutboundId,
            'selected_return_id' => $selectedReturnId,
            'trip_type' => $trip_type,
            'round_trip' => $roundTrip,
            'selection_incomplete' => $selectionIncomplete,
        ];

        $this->request->getSession()->write('FlightSelection', $flightSelection);

        $airportOptions = $this->fetchTable('Airports')
            ->find()
            ->select(['id', 'name', 'city', 'code'])
            ->order(['city' => 'ASC', 'name' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->combine('code', function ($row) {
                return trim($row['city'] . ' - ' . $row['name'] . ' (' . $row['code'] . ')');
            })
            ->toArray();

        $from_label = $airportOptions[$fromCode] ?? $from;
        $to_label = $airportOptions[$toCode] ?? $to;

        $this->set(compact(
            'from',
            'to',
            'from_label',
            'to_label',
            'departure_date',
            'return_date',
            'seat_type',
            'passengers',
            'airline_id',
            'max_price',
            'selectedOutboundFlight',
            'selectedReturnFlight',
            'roundTrip',
            'selectionIncomplete',
            'trip_type'
        ));
    }

    public function airportSuggestions()
    {
        $this->request->allowMethod(['get']);

        $term = trim((string)$this->request->getQuery('q', ''));
        $limit = (int)$this->request->getQuery('limit', 6);

        $query = $this->fetchTable('Airports')
            ->find()
            ->select(['id', 'name', 'city', 'code'])
            ->limit($limit);

        if ($term !== '' && mb_strlen($term) >= 1) {
            $query->where([
                'OR' => [
                    'name LIKE' => "%$term%",
                    'city LIKE' => "%$term%",
                    'code LIKE' => strtoupper($term) . '%',
                ],
            ]);
        }

        $airports = $query->toArray();

        $suggestions = array_map(fn($a) => [
            'id' => $a->id,
            'label' => $a->name . ' (' . $a->code . ')',
            'value' => $a->code,
        ], $airports);

        $this->response = $this->response->withType('application/json');
        $this->response = $this->response->withStringBody(json_encode([
            'suggestions' => $suggestions
        ]));

        return $this->response;
    }

    public function information()
    {
        // Get flight selection from session instead of URL parameters
        $flightSelection = $this->request->getSession()->read('FlightSelection');

        if (!$flightSelection) {
            $this->Flash->error('Flight selection not found. Please start your search again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Extract data from session
        $from = $flightSelection['from'];
        $to = $flightSelection['to'];
        $fromCode = $flightSelection['from_code'];
        $toCode = $flightSelection['to_code'];
        $departure_date = $flightSelection['departure_date'];
        $return_date = $flightSelection['return_date'];
        $airline_id = $flightSelection['airline_id'];
        $seat_type = $flightSelection['seat_type'];
        $passengers = $flightSelection['passengers'];
        $selectedOutboundId = $flightSelection['selected_outbound_id'];
        $selectedReturnId = $flightSelection['selected_return_id'];
        $max_price = $flightSelection['max_price'];
        $trip_type = $flightSelection['trip_type'];
        $roundTrip = $flightSelection['round_trip'];

        // Validate that flights still exist and are valid
        [$fromAirport, $toAirport] = $this->_parseAndValidateAirports($from, $to);

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Airport selection is no longer valid. Please start your search again.');
            $this->request->getSession()->delete('FlightSelection');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $flightsTable = $this->fetchTable('Flights');

        $selectedOutboundFlight = $flightsTable->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->where([
                'Flights.id' => $selectedOutboundId,
                'departure_airport_id' => $fromAirport->id,
                'arrival_airport_id' => $toAirport->id,
            ])
            ->first();

        if (!$selectedOutboundFlight) {
            $this->Flash->error('Selected outbound flight is no longer available. Please start your search again.');
            $this->request->getSession()->delete('FlightSelection');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $selectedReturnFlight = null;
        if ($roundTrip && $selectedReturnId) {
            $selectedReturnFlight = $flightsTable->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where([
                    'Flights.id' => $selectedReturnId,
                    'departure_airport_id' => $toAirport->id,
                    'arrival_airport_id' => $fromAirport->id,
                ])
                ->first();

            if (!$selectedReturnFlight) {
                $this->Flash->error('Selected return flight is no longer available. Please start your search again.');
                $this->request->getSession()->delete('FlightSelection');
                return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
            }
        }

        $airportOptions = $this->fetchTable('Airports')
            ->find()
            ->select(['id', 'name', 'city', 'code'])
            ->order(['city' => 'ASC', 'name' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->combine('code', function ($row) {
                return trim($row['city'] . ' - ' . $row['name'] . ' (' . $row['code'] . ')');
            })
            ->toArray();

        $from_label = $airportOptions[$fromCode] ?? $from;
        $to_label = $airportOptions[$toCode] ?? $to;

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
                'gender' => $user->gender ?? ''
            ];
        }

        $this->set(compact(
            'from',
            'to',
            'from_label',
            'to_label',
            'departure_date',
            'return_date',
            'seat_type',
            'passengers',
            'airline_id',
            'max_price',
            'selectedOutboundFlight',
            'selectedReturnFlight',
            'roundTrip',
            'trip_type',
            'selectedOutboundId',
            'selectedReturnId',
            'loggedInUser'
        ));
    }

    public function confirmed()
    {
        $this->request->allowMethod(['post']);

        // Get flight selection from session instead of form data
        $flightSelection = $this->request->getSession()->read('FlightSelection');

        if (!$flightSelection) {
            $this->Flash->error('Flight selection not found. Please start your search again.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $data = $this->request->getData();

        // Extract flight selection data from session
        $from = $flightSelection['from'];
        $to = $flightSelection['to'];
        $departure_date = $flightSelection['departure_date'];
        $return_date = $flightSelection['return_date'];
        $seat_type = $flightSelection['seat_type'];
        $passengers = (int)$flightSelection['passengers'];
        $selectedOutboundId = $flightSelection['selected_outbound_id'];
        $selectedReturnId = $flightSelection['selected_return_id'];
        $trip_type = $flightSelection['trip_type'];

        // Validate required fields
        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email'])) {
            $this->Flash->error('Please provide your name and email address.');
            return $this->redirect($this->referer());
        }

        // Validate Turnstile response with CloudFlare
        $turnstileToken = $this->request->getData('cf-turnstile-response');
        if ($turnstileToken) {
            $turnstileResponse = $this->Turnstile->validateTurnstile($turnstileToken, $this->request->clientIp());
            // On failed validation, send user back to information page and try again
            if (!$turnstileResponse || !$turnstileResponse['success']) {
                $this->log('Turnstile Response Error: ' . json_encode($turnstileResponse));
                $this->Flash->error('CAPTCHA challenge failed. Please try again.');

                return $this->redirect($this->referer());
            }
        }

        // Get user if logged in
        $userId = null;
        if ($this->Authentication->getIdentity()) {
            $userId = $this->Authentication->getIdentity()->get('id');
        }

        // Create the flight enquiry
        $flightEnquiriesTable = $this->fetchTable('FlightEnquiries');
        $enquiry = $flightEnquiriesTable->newEntity([
            'user_id' => $userId,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'cabin_type' => $seat_type ?: 'economy',
            'trip_type' => $trip_type,
            'number_of_passengers' => $passengers,
            'status' => 'pending',
            'special_requests' => $data['special_requests'] ?? null,
            'date' => date('Y-m-d H:i:s'),
        ]);

        // Save the enquiry
        if (!$flightEnquiriesTable->save($enquiry)) {
            $this->Flash->error('There was an error saving your enquiry. Please try again.');
            return $this->redirect($this->referer());
        }

        // Save flight details
        $flightEnquiryFlightsTable = $this->fetchTable('FlightEnquiryFlights');
        $flightsTable = $this->fetchTable('Flights');

        // Get outbound flight details
        $outboundFlight = $flightsTable->find()
            ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
            ->where(['Flights.id' => $selectedOutboundId])
            ->first();

        if ($outboundFlight) {
            $outboundFlightData = $flightEnquiryFlightsTable->newEntity([
                'enquiry_id' => $enquiry->id,
                'outbound_flight_id' => $outboundFlight->id,
                'outbound_airline_name' => $outboundFlight->airline->name,
                'outbound_departure_airport' => $outboundFlight->departure_airport->code,
                'outbound_arrival_airport' => $outboundFlight->arrival_airport->code,
                'outbound_departure_time' => $outboundFlight->departure_time,
                'outbound_arrival_time' => $outboundFlight->arrival_time,
                'outbound_price' => $outboundFlight->price,
            ]);

            // Add return flight if round trip
            if ($trip_type === 'return' && $selectedReturnId) {
                $returnFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where(['Flights.id' => $selectedReturnId])
                    ->first();

                if ($returnFlight) {
                    $outboundFlightData->return_flight_id = $returnFlight->id;
                    $outboundFlightData->return_airline_name = $returnFlight->airline->name;
                    $outboundFlightData->return_departure_airport = $returnFlight->departure_airport->code;
                    $outboundFlightData->return_arrival_airport = $returnFlight->arrival_airport->code;
                    $outboundFlightData->return_departure_time = $returnFlight->departure_time;
                    $outboundFlightData->return_arrival_time = $returnFlight->arrival_time;
                    $outboundFlightData->return_price = $returnFlight->price;
                }
            }

            $flightEnquiryFlightsTable->save($outboundFlightData);
        }

        // Save guest information
        $enquiryGuestsTable = $this->fetchTable('EnquiryGuests');

        // Save the lead traveller as the first guest
        if (!empty($data['first_name']) && !empty($data['last_name'])) {
            $leadGuest = $enquiryGuestsTable->newEntity([
                'enquiry_id' => $enquiry->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'date_of_birth' => $data['date_of_birth'] ?? null,
                'gender' => $data['gender'] ?? null,
            ]);

            $enquiryGuestsTable->save($leadGuest);
        }

        // Save additional guest information
        if (isset($data['guests']) && is_array($data['guests'])) {
            foreach ($data['guests'] as $guestData) {
                if (!empty($guestData['first_name']) && !empty($guestData['last_name'])) {
                    $guest = $enquiryGuestsTable->newEntity([
                        'enquiry_id' => $enquiry->id,
                        'first_name' => $guestData['first_name'],
                        'last_name' => $guestData['last_name'],
                        'date_of_birth' => $guestData['date_of_birth'] ?? null,
                        'gender' => $guestData['gender'] ?? null,
                    ]);

                    $enquiryGuestsTable->save($guest);
                }
            }
        }

        // Clear the flight selection from session after successful submission
        $this->request->getSession()->delete('FlightSelection');

        $this->set(compact('enquiry'));
    }
}
