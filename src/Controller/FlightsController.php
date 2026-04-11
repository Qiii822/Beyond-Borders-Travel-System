<?php
declare(strict_types=1);

namespace App\Controller;

class FlightsController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['search', 'results']);
    }
    public function results()
    {
        $query = $this->request->getQuery();

        $from = $query['from'] ?? '';
        $to = $query['to'] ?? '';
        $departure_date = $query['depart'] ?? '';
        $passengers = $query['passengers'] ?? '1';

        // Fake flight data (for now)
        $flights = [
            [
                'airline' => 'Qantas',
                'from' => $from,
                'to' => $to,
                'time' => '08:00 - 10:00',
                'price' => 120
            ],
            [
                'airline' => 'Jetstar',
                'from' => $from,
                'to' => $to,
                'time' => '12:00 - 14:00',
                'price' => 95
            ],
            [
                'airline' => 'Virgin Australia',
                'from' => $from,
                'to' => $to,
                'time' => '18:00 - 20:00',
                'price' => 140
            ]
        ];

        $this->set(compact('flights', 'from', 'to', 'departure_date', 'passengers'));    }

    public function search()
    {
        $query = $this->request->getQuery();

        $from = $query['from'] ?? '';
        $to = $query['to'] ?? '';
        $departure_date = $query['depart'] ?? '';
        $passengers = $query['passengers'] ?? 1;

        // Fake data (for now)
        $flights = [
            ['airline' => 'Qantas', 'time' => '08:00 - 10:00', 'price' => 320],
            ['airline' => 'Jetstar', 'time' => '12:00 - 14:00', 'price' => 250],
            ['airline' => 'Virgin', 'time' => '18:00 - 20:00', 'price' => 300],
        ];

        $this->set(compact('from', 'to', 'departure_date', 'passengers', 'flights'));
    }
}
