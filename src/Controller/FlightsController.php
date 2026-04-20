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

        $this->Authentication->allowUnauthenticated(['search', 'results', 'confirm', 'information', 'confirmed', 'airportSuggestions']);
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
        $query = $this->request->getQuery();

        $from = $query['from'] ?? $query['from_label'] ?? '';
        $to = $query['to'] ?? $query['to_label'] ?? '';
        $departure_date = $query['depart'] ?? '';
        $return_date = $query['return-date'] ?? '';
        $airline_id = $query['airline_id'] ?? '';
        $seat_type = $query['seat_type'] ?? '';
        $max_price = $query['max_price'] ?? '';
        $passengers = $query['passengers'] ?? '1';
        $selectedOutboundId = $query['selected_outbound'] ?? null;
        $selectedReturnId = $query['selected_return'] ?? null;
        $invalidMessage = '';

        if (empty($from) || empty($to)) {
            $invalidMessage = 'Please select both departure and arrival airports.';
        }

        [$fromAirport, $toAirport, $fromCode, $toCode] = $this->_parseAndValidateAirports($from, $to);

        $trip_type = $query['trip_type'] ?? 'return';
        $roundTrip = $trip_type === 'return';

        if ($invalidMessage === '' && (!$fromAirport || !$toAirport)) {
            $invalidMessage = 'Invalid airport selection. Please choose a valid departure and arrival airport.';
        }

        if ($invalidMessage === '' && $roundTrip && !empty($departure_date) && !empty($return_date) && !$this->_isValidRoundTripDates($departure_date, $return_date)) {
            $invalidMessage = 'Return date must be after the departure date.';
        }

        $flightsTable = $this->fetchTable('Flights');
        $step = $query['step'] ?? 'departure';
        if (!in_array($step, ['departure', 'return', 'review'], true)) {
            $step = 'departure';
        }
        if ($step === 'return' && (empty($selectedOutboundId) || !$roundTrip)) {
            $step = 'departure';
        }
        if ($step === 'review' && (empty($selectedOutboundId) || ($roundTrip && empty($selectedReturnId)))) {
            $step = 'departure';
        }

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

            if (!empty($selectedOutboundId)) {
                $selectedOutboundFlight = $flightsTable->find()
                    ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                    ->where([
                        'Flights.id' => $selectedOutboundId,
                        'departure_airport_id' => $fromAirport->id,
                        'arrival_airport_id' => $toAirport->id,
                    ])
                    ->first();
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

                if ($selectedOutboundFlight && $selectedReturnFlight) {
                    $outboundDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedOutboundFlight->departure_time->format('Y-m-d H:i:s'));
                    $returnDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedReturnFlight->departure_time->format('Y-m-d H:i:s'));
                    if (!$outboundDeparture || !$returnDeparture || $returnDeparture <= $outboundDeparture) {
                        $invalidMessage = 'Selected return flight must depart after the selected outbound flight.';
                        $selectedReturnFlight = null;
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

        $params = [];
        foreach (['from', 'to', 'depart', 'return-date', 'airline_id', 'seat_type', 'passengers', 'max_price', 'trip_type'] as $field) {
            if (isset($query[$field]) && $query[$field] !== '') {
                $params[$field] = $query[$field];
            }
        }

        return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $params]);
    }

    public function confirm()
    {
        $query = $this->request->getQuery();

        $from = $query['from'] ?? $query['from_label'] ?? '';
        $to = $query['to'] ?? $query['to_label'] ?? '';
        $departure_date = $query['depart'] ?? '';
        $return_date = $query['return-date'] ?? '';
        $airline_id = $query['airline_id'] ?? '';
        $seat_type = $query['seat_type'] ?? '';
        $passengers = $query['passengers'] ?? '1';
        $selectedOutboundId = $query['selected_outbound'] ?? null;
        $selectedReturnId = $query['selected_return'] ?? null;
        $max_price = $query['max_price'] ?? '';
        $trip_type = $query['trip_type'] ?? 'return';

        if (empty($from) || empty($to) || empty($selectedOutboundId)) {
            $this->Flash->error('Please select at least an outbound flight before confirming.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
        }

        [$fromAirport, $toAirport, $fromCode, $toCode] = $this->_parseAndValidateAirports($from, $to);

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Invalid airport selection. Please choose valid departure and arrival airports.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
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
            return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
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
                    return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
                }

                $outboundDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedOutboundFlight->departure_time->format('Y-m-d H:i:s'));
                $returnDeparture = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $selectedReturnFlight->departure_time->format('Y-m-d H:i:s'));
                if (!$outboundDeparture || !$returnDeparture || $returnDeparture <= $outboundDeparture) {
                    $this->Flash->error('Return flight must depart after the selected outbound flight.');
                    return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
                }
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
        $query = $this->request->getQuery();

        $from = $query['from'] ?? $query['from_label'] ?? '';
        $to = $query['to'] ?? $query['to_label'] ?? '';
        $departure_date = $query['depart'] ?? '';
        $return_date = $query['return-date'] ?? '';
        $airline_id = $query['airline_id'] ?? '';
        $seat_type = $query['seat_type'] ?? '';
        $passengers = $query['passengers'] ?? '1';
        $selectedOutboundId = $query['selected_outbound'] ?? null;
        $selectedReturnId = $query['selected_return'] ?? null;
        $max_price = $query['max_price'] ?? '';
        $trip_type = $query['trip_type'] ?? 'return';

        if (empty($from) || empty($to) || empty($selectedOutboundId)) {
            $this->Flash->error('Please select at least an outbound flight before entering information.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
        }

        [$fromAirport, $toAirport, $fromCode, $toCode] = $this->_parseAndValidateAirports($from, $to);

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Invalid airport selection. Please choose valid departure and arrival airports.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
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
            return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
        }

        $selectedReturnFlight = null;
        if ($roundTrip) {
            if (empty($selectedReturnId)) {
                $this->Flash->error('Return flight selection is required for round-trip journeys.');
                return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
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
                    return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $query]);
                }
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
            'trip_type'
        ));
    }

    public function confirmed()
    {
        $this->request->allowMethod(['post']);

        $data = $this->request->getData();

        // Extract flight selection data
        $from = $data['from'] ?? '';
        $to = $data['to'] ?? '';
        $departure_date = $data['departure_date'] ?? '';
        $return_date = $data['return_date'] ?? '';
        $seat_type = $data['seat_type'] ?? '';
        $passengers = (int)($data['passengers'] ?? 1);
        $selectedOutboundId = $data['selected_outbound'] ?? null;
        $selectedReturnId = $data['selected_return'] ?? null;
        $trip_type = $data['trip_type'] ?? 'return';

        // Validate required fields
        if (empty($data['first_name']) || empty($data['last_name']) || empty($data['email'])) {
            $this->Flash->error('Please provide your name and email address.');
            return $this->redirect($this->referer());
        }

        if (empty($selectedOutboundId)) {
            $this->Flash->error('Flight selection is missing. Please start over.');
            return $this->redirect(['controller' => 'Flights', 'action' => 'search']);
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
        if (isset($data['guests']) && is_array($data['guests'])) {
            $enquiryGuestsTable = $this->fetchTable('EnquiryGuests');

            foreach ($data['guests'] as $guestData) {
                if (!empty($guestData['first_name']) && !empty($guestData['last_name'])) {
                    $guest = $enquiryGuestsTable->newEntity([
                        'enquiry_id' => $enquiry->id,
                        'first_name' => $guestData['first_name'],
                        'last_name' => $guestData['last_name'],
                        'date_of_birth' => $guestData['date_of_birth'] ?? null,
                        'gender' => $guestData['gender'] ?? null,
                        'seat_preference' => $guestData['seat_preference'] ?? null,
                    ]);

                    $enquiryGuestsTable->save($guest);
                }
            }
        }

        $this->set(compact('enquiry'));
    }
}
