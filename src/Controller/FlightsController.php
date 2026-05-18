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
            ->orderBy(['name' => 'ASC'])
            ->toArray();
    }

    private function _airportOptions(): array
    {
        return $this->fetchTable('Airports')
            ->find('list', keyField: 'id', valueField: function ($row) {
                return $row->city . ' — ' . $row->name . ' (' . $row->code . ')';
            })
            ->orderBy(['city' => 'ASC', 'name' => 'ASC'])
            ->toArray();
    }

    private function _countryOptions(): array
    {
        $results = $this->fetchTable('Countries')
            ->find('list', keyField: 'id', valueField: 'country_name')
            ->orderBy(['country_name' => 'ASC'])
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

    // Admin actions
    public function index()
    {
        $this->requireAdmin();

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

        $query->orderBy(['Flights.departure_time' => 'ASC']);

        $flights = $this->paginate($query);

        $this->set(compact('flights') + [
            'airlineOptions' => $this->_airlineOptions(),
            'airportOptions' => $this->_airportOptions(),
            'countryOptions' => $this->_countryOptions(),
        ]);
    }

    public function add()
    {
        $this->requireAdmin();

        $flight = $this->Flights->newEmptyEntity();

        if ($this->request->is('post')) {
            $flight = $this->Flights->patchEntity($flight, $this->request->getData());

            if ($this->Flights->save($flight)) {
                $this->Flash->success(__('The flight has been saved.'));
                return $this->redirect(['action' => 'edit', $flight->id]);
            }
            $this->Flash->error(__('The flight could not be saved. Please try again.'));
        }

        $this->set([
            'flight'         => $flight,
            'airlineOptions' => $this->_airlineOptions(),
            'airportOptions' => $this->_airportOptions(),
            'countryOptions' => $this->_countryOptions(),
        ]);

        $this->render('edit');
    }

    public function edit($id = null)
    {
        $this->requireAdmin();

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
        $this->requireAdmin();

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

        // Validate dates are not in the past
        $today = new \DateTimeImmutable('today');
        $departDate = \DateTimeImmutable::createFromFormat('Y-m-d', $departure_date);
        if (!$departDate || $departDate < $today) {
            $this->Flash->error('Departure date cannot be in the past. Please start a new search.');
            $this->request->getSession()->delete('FlightSearch');
            return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
        }

        if ($trip_type === 'return' && !empty($return_date)) {
            $returnDateObj = \DateTimeImmutable::createFromFormat('Y-m-d', $return_date);
            if (!$returnDateObj || $returnDateObj < $today) {
                $this->Flash->error('Return date cannot be in the past. Please start a new search.');
                $this->request->getSession()->delete('FlightSearch');
                return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
            }
        }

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

            $outboundFlights = $outboundQuery->orderBy(['departure_time' => 'ASC'])->all();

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

                $returnFlights = $returnQuery->orderBy(['departure_time' => 'ASC'])->all();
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
            ->orderBy(['name' => 'ASC'])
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
            ->orderBy(['city' => 'ASC', 'name' => 'ASC'])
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
        $depart = $query['depart'] ?? '';
        $departure_date = $depart;
        $trip_type = $query['trip_type'] ?? 'return';
        $passengers = $query['passengers'] ?? '1';
        $seat_type = $query['seat_type'] ?? 'ECONOMY';
        $airline_id = $query['airline_id'] ?? '';
        $max_price = $query['max_price'] ?? '';
        $return_date = $query['return-date'] ?? '';

        $invalidMessage = '';
        $from_label = $from;
        $to_label = $to;
        $fromCode = '';
        $toCode = '';

        // Only validate and redirect if we have actual search parameters
        if (!empty($this->request->getQuery('submitted'))) {
            // If from/to are empty but labels are provided, use the labels
            if (empty($from) && !empty($query['from_label'])) {
                $from = $query['from_label'];
            }
            if (empty($to) && !empty($query['to_label'])) {
                $to = $query['to_label'];
            }

            if (empty($from) || empty($to)) {
                $invalidMessage = 'Please select both departure and arrival airports.';
            } elseif (empty($depart)) {
                $invalidMessage = 'Please select a departure date.';
            } elseif ($trip_type === 'return' && empty($return_date)) {
                $invalidMessage = 'Please select a return date for your round trip.';
            } elseif ($trip_type === 'return' && !empty($depart) && !empty($return_date) && !$this->_isValidRoundTripDates($depart, $return_date)) {
                $invalidMessage = 'Return date must be after the departure date.';
            }

            if (empty($invalidMessage)) {
                [$fromAirport, $toAirport, $fromCode, $toCode] = $this->_parseAndValidateAirports($from, $to);

                if (!$fromAirport || !$toAirport) {
                    $invalidMessage = 'Invalid departure or arrival airport selection. Please choose an airport from the suggestions.';
                } else {
                    // Validate departure date is not in the past
                    $today = new \DateTimeImmutable('today');
                    $departDate = \DateTimeImmutable::createFromFormat('Y-m-d', $depart);
                    if ($departDate < $today) {
                        $invalidMessage = 'Departure date cannot be in the past.';
                    } elseif ($trip_type === 'return' && !empty($return_date)) {
                        $returnDateObj = \DateTimeImmutable::createFromFormat('Y-m-d', $return_date);
                        if ($returnDateObj < $today) {
                            $invalidMessage = 'Return date cannot be in the past.';
                        }
                    }

                    if (empty($invalidMessage)) {
                        // Store validated search criteria in session for security
                        $searchCriteria = [
                            'from'        => $from,
                            'to'          => $to,
                            'from_code'   => $fromCode,
                            'to_code'     => $toCode,
                            'depart'      => $depart,
                            'return-date' => $return_date,
                            'airline_id'  => $airline_id,
                            'seat_type'   => $seat_type,
                            'passengers'  => $passengers,
                            'max_price'   => $max_price,
                            'trip_type'   => $trip_type,
                        ];

                        $this->request->getSession()->write('FlightSearch', $searchCriteria);
                        return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
                    }
                }
            }

            // Set labels for display
            $airports = $this->fetchTable('Airports');
            $airportOptions = $airports
                ->find()
                ->select(['id', 'name', 'city', 'code'])
                ->orderBy(['city' => 'ASC', 'name' => 'ASC'])
                ->enableHydration(false)
                ->all()
                ->combine('code', function ($row) {
                    return trim($row['city'] . ' - ' . $row['name'] . ' (' . $row['code'] . ')');
                })
                ->toArray();

            if (!empty($fromCode)) {
                $from_label = $airportOptions[$fromCode] ?? $from;
            }
            if (!empty($toCode)) {
                $to_label = $airportOptions[$toCode] ?? $to;
            }
        }

        // Set variables for the search template
        $this->set(compact(
            'from',
            'to',
            'from_label',
            'to_label',
            'departure_date',
            'return_date',
            'trip_type',
            'passengers',
            'seat_type',
            'airline_id',
            'max_price',
            'invalidMessage'
        ));
    }

    public function confirm()
    {
        // Get search criteria from session
        $searchCriteria = $this->request->getSession()->read('FlightSearch');

        if (!$searchCriteria) {
            $this->Flash->error('Search criteria not found. Please start a new search.');
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        // Validate dates are not in the past
        $today = new \DateTimeImmutable('today');
        $departure_date = $searchCriteria['depart'];
        $return_date = $searchCriteria['return-date'];
        
        $departDate = \DateTimeImmutable::createFromFormat('Y-m-d', $departure_date);
        if (!$departDate || $departDate < $today) {
            $this->Flash->error('Departure date is in the past. Please start a new search.');
            $this->request->getSession()->delete('FlightSearch');
            return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
        }

        if (!empty($return_date)) {
            $returnDateObj = \DateTimeImmutable::createFromFormat('Y-m-d', $return_date);
            if (!$returnDateObj || $returnDateObj < $today) {
                $this->Flash->error('Return date is in the past. Please start a new search.');
                $this->request->getSession()->delete('FlightSearch');
                return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
            }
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

        // Hand off to the unified review page — Bookings::confirm reads both
        // FlightSelection and HotelSelection from the session.
        return $this->redirect(['controller' => 'Bookings', 'action' => 'confirm']);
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

    public function rebook($bookingId = null)
    {
        if (!$bookingId) {
            $this->Flash->error('Booking not found.');
            return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
        }

        $user = $this->request->getAttribute('identity');

        // Get booking with flight booking details
        $booking = $this->fetchTable('Bookings')
            ->find()
            ->contain(['FlightBookings' => ['FlightBookingFlights']])
            ->where(['Bookings.id' => $bookingId])
            ->first();

        // Ownership guard — admins bypass
        if (!$booking || !$user || ($user->roles !== 'admin' && $booking->user_id !== $user->id)) {
            throw new ForbiddenException('You are not authorised to rebook this booking.');
        }

        // Get flight booking
        $flightBookings = $booking->flight_bookings;
        if (empty($flightBookings)) {
            $this->Flash->error('No flights found for this booking.');
            return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
        }

        $flightBooking = $flightBookings[0];
        $flightData = !empty($flightBooking->flight_booking_flights) ? $flightBooking->flight_booking_flights[0] : null;

        if (!$flightData) {
            $this->Flash->error('Flight data not found for this booking.');
            return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
        }

        // Extract airport codes from denormalized flight data
        $fromCode = $flightData->outbound_departure_airport;
        $toCode = $flightData->outbound_arrival_airport;
        
        // Calculate duration of original trip to maintain same length
        $originalDeparture = $flightData->outbound_departure_time;
        $originalReturn = $flightData->return_departure_time;
        
        // Start from today
        $today = new \DateTimeImmutable('today');
        $departure_date = $today->format('Y-m-d');
        
        // If return flight exists, calculate duration and apply to new dates
        if ($originalReturn) {
            $duration = $originalDeparture->diff($originalReturn)->days;
            $newReturnDate = $today->modify("+{$duration} days");
            $return_date = $newReturnDate->format('Y-m-d');
        } else {
            $return_date = '';
        }

        // Look up airport details for labels
        $airports = $this->fetchTable('Airports');
        $fromAirport = $airports->find()
            ->where(['code' => $fromCode])
            ->first();
        $toAirport = $airports->find()
            ->where(['code' => $toCode])
            ->first();

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Airport data not found.');
            return $this->redirect(['controller' => 'Bookings', 'action' => 'index']);
        }

        // Build search criteria
        $searchCriteria = [
            'from'        => $fromCode,
            'to'          => $toCode,
            'from_code'   => $fromCode,
            'to_code'     => $toCode,
            'depart'      => $departure_date,
            'return-date' => $return_date,
            'airline_id'  => '',
            'seat_type'   => $flightBooking->cabin_type ?? 'ECONOMY',
            'passengers'  => $flightBooking->number_of_passengers ?? '1',
            'max_price'   => '',
            'trip_type'   => $flightBooking->trip_type ?? 'oneway',
        ];

        $this->request->getSession()->write('FlightSearch', $searchCriteria);

        return $this->redirect(['controller' => 'Flights', 'action' => 'results']);
    }

    public function information()
    {
        return $this->redirect(['controller' => 'Bookings', 'action' => 'information']);
    }
}