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

        $this->Authentication->allowUnauthenticated(['search', 'results', 'airportSuggestions']);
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
        $invalidMessage = '';

        $airports = $this->fetchTable('Airports');

        if (empty($from) || empty($to)) {
            $invalidMessage = 'Please select both departure and arrival airports.';
        }

        $fromCode = null;
        if (preg_match('/\(([A-Z]{3})\)$/', strtoupper(trim($from)), $matches)) {
            $fromCode = $matches[1];
        }

        $toCode = null;
        if (preg_match('/\(([A-Z]{3})\)$/', strtoupper(trim($to)), $matches)) {
            $toCode = $matches[1];
        }

        $fromAirport = null;
        $toAirport = null;
        if ($invalidMessage === '') {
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

            if (!$fromAirport || !$toAirport) {
                $invalidMessage = 'Invalid airport selection. Please choose a valid departure and arrival airport.';
            }
        }

        $fromCode = null;
        if (preg_match('/\(([A-Z]{3})\)$/', strtoupper(trim($from)), $matches)) {
            $fromCode = $matches[1];
        }

        $toCode = null;
        if (preg_match('/\(([A-Z]{3})\)$/', strtoupper(trim($to)), $matches)) {
            $toCode = $matches[1];
        }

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

        $flightsTable = $this->fetchTable('Flights');

        if ($invalidMessage !== '') {
            $flights = $flightsTable->find()->where(['1 = 0'])->all();
        } else {
            $flights = $flightsTable->find()
                ->contain(['Airlines', 'DepartureAirports', 'ArrivalAirports'])
                ->where([
                    'departure_airport_id' => $fromAirport->id,
                    'arrival_airport_id' => $toAirport->id,
                ]);

            if (!empty($departure_date)) {
                $departureStart = $departure_date . ' 00:00:00';
                $departureEnd = $departure_date . ' 23:59:59';
                $flights->andWhere([
                    'departure_time >=' => $departureStart,
                    'departure_time <=' => $departureEnd,
                ]);
            }

            if (!empty($return_date)) {
                $returnDate = new DateTimeImmutable($return_date);
                $returnStart = $returnDate->modify('-1 day')->format('Y-m-d 00:00:00');
                $returnEnd = $returnDate->modify('+1 day')->format('Y-m-d 23:59:59');
                $flights->andWhere([
                    'arrival_time >=' => $returnStart,
                    'arrival_time <=' => $returnEnd,
                ]);
            }

            if (!empty($airline_id)) {
                $flights->andWhere(['airline_id' => $airline_id]);
            }

            if (!empty($max_price)) {
                $flights->andWhere(['price <=' => $max_price]);
            }

            $flights = $flights->order(['departure_time' => 'ASC'])->all();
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

        $this->set(compact(
            'flights',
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
            'invalidMessage'
        ));
    }

    public function search()
    {
        $query = $this->request->getQuery();
        $from = $query['from'] ?? $query['from_label'] ?? '';
        $to = $query['to'] ?? $query['to_label'] ?? '';

        if (empty($from) || empty($to)) {
            $this->Flash->error('Please select both departure and arrival airports.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $airports = $this->fetchTable('Airports');

        $parseAirportCode = function (string $value) {
            if (preg_match('/\(([A-Z]{3})\)$/', strtoupper(trim($value)), $matches)) {
                return $matches[1];
            }
            return '';
        };

        $fromCode = $parseAirportCode($from);
        $toCode = $parseAirportCode($to);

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

        if (!$fromAirport || !$toAirport) {
            $this->Flash->error('Invalid departure or arrival airport selection. Please choose an airport from the suggestions.', ['key' => 'hero']);
            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $params = [];
        foreach (['from', 'to', 'depart', 'return-date', 'airline_id', 'seat_type', 'passengers', 'max_price'] as $field) {
            if (isset($query[$field]) && $query[$field] !== '') {
                $params[$field] = $query[$field];
            }
        }

        return $this->redirect(['controller' => 'Flights', 'action' => 'results', '?' => $params]);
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
