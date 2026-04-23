<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\ForbiddenException;

use Cake\Http\Exception\BadRequestException;
use DateTimeImmutable;

class FlightsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['search', 'results', 'confirm', 'airportSuggestions']);
    }

    private function _airlineOptions(): array
    {
        return $this->fetchTable('Airlines')
            ->find('list', keyField: 'id', valueField: 'name')
            ->order(['name' => 'ASC'])
            ->toArray();
    }

    private function _airportOptions(): array
    {
        return $this->fetchTable('Airports')
            ->find('list', keyField: 'id', valueField: function ($row) {
                return $row->city . ' — ' . $row->name . ' (' . $row->code . ')';
            })
            ->order(['city' => 'ASC', 'name' => 'ASC'])
            ->toArray();
    }

    private function _countryOptions(): array
    {
        $results = $this->fetchTable('Countries')
            ->find('list', keyField: 'id', valueField: 'country_name')
            ->order(['country_name' => 'ASC'])
            ->toArray();
        return $results;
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

    public function index()
    {
        $user = $this->request->getAttribute('identity');
        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $q = $this->request->getQuery();

        $query = $this->Flights->find()
            ->contain(['Airlines', 'DepartureAirports' => ['Countries'], 'ArrivalAirports']);

        if (!empty($q['airline_id'])) {
            $query->andWhere(['Flights.airline_id' => $q['airline_id']]);
        }

        if (!empty($q['country_id'])) {
            $airportIds = $this->fetchTable('Airports')
                ->find()
                ->select(['id'])
                ->where(['country_id' => $q['country_id']])
                ->all()
                ->extract('id')
                ->toList();

            $query->andWhere([
                'OR' => [
                    'Flights.departure_airport_id IN' => $airportIds ?: [0],
                    'Flights.arrival_airport_id IN'   => $airportIds ?: [0],
                ],
            ]);
        }

        if (!empty($q['departure_airport_id'])) {
            $query->andWhere(['Flights.departure_airport_id' => $q['departure_airport_id']]);
        }
        if (!empty($q['arrival_airport_id'])) {
            $query->andWhere(['Flights.arrival_airport_id' => $q['arrival_airport_id']]);
        }
        if (!empty($q['departure_date'])) {
            $query->andWhere([
                'Flights.departure_time >=' => $q['departure_date'] . ' 00:00:00',
                'Flights.departure_time <=' => $q['departure_date'] . ' 23:59:59',
            ]);
        }
        if (!empty($q['max_price']) && is_numeric($q['max_price'])) {
            $query->andWhere(['Flights.price <=' => $q['max_price']]);
        }

        $query->order(['Flights.departure_time' => 'ASC']);

        $flights = $this->paginate($query);

        $this->set(compact('flights') + [
            'airlineOptions' => $this->_airlineOptions(),
            'airportOptions' => $this->_airportOptions(),
            'countryOptions' => $this->_countryOptions(),
        ]);
    }

    public function add()
    {
        $user = $this->request->getAttribute('identity');
        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $flight = $this->Flights->newEmptyEntity();

        if ($this->request->is('post')) {
            $flight = $this->Flights->patchEntity($flight, $this->request->getData());

            if ($this->Flights->save($flight)) {
                $this->Flash->success(__('The flight has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The flight could not be saved. Please try again.'));
        }

        $this->set([
            'flight'         => $flight,
            'airlineOptions' => $this->_airlineOptions(),
            'airportOptions' => $this->_airportOptions(),
            'countryOptions' => $this->_countryOptions(),
        ]);
    }

    public function edit($id = null)
    {
        $user = $this->request->getAttribute('identity');
        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $flight = $this->Flights->get($id, contain: ['Airlines', 'DepartureAirports', 'ArrivalAirports']);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $flight = $this->Flights->patchEntity($flight, $this->request->getData());

            if ($this->Flights->save($flight)) {
                $this->Flash->success(__('The flight has been saved.'));
                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The flight could not be saved. Please try again.'));
        }

        $this->set([
            'flight'         => $flight,
            'airlineOptions' => $this->_airlineOptions(),
            'airportOptions' => $this->_airportOptions(),
        ]);
    }

    public function delete($id = null)
    {
        $user = $this->request->getAttribute('identity');
        if (!$user || $user->roles !== 'admin') {
            throw new ForbiddenException('Admin access only.');
        }

        $this->request->allowMethod(['post', 'delete']);

        $flight = $this->Flights->get($id);

        if ($this->Flights->delete($flight)) {
            $this->Flash->success(__('Flight #{0} has been deleted.', $id));
        } else {
            $this->Flash->error(__('Flight #{0} could not be deleted. Please try again.', $id));
        }

        return $this->redirect(['action' => 'index']);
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
            'from'        => $from,
            'to'          => $to,
            'from_code'   => $fromCode,
            'to_code'     => $toCode,
            'depart'      => $depart,
            'return-date' => $query['return-date'] ?? '',
            'airline_id'  => $query['airline_id'] ?? '',
            'seat_type'   => $query['seat_type'] ?? '',
            'passengers'  => $query['passengers'] ?? '1',
            'max_price'   => $query['max_price'] ?? '',
            'trip_type'   => $trip_type,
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

        $session  = $this->request->getSession();
        $formData = $session->consume('FlightEnquiryFormData');

        if ($formData) {
            $this->request = $this->request->withParsedBody($formData);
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
}