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
}
