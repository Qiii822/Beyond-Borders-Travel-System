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

        if (empty($from) || empty($to) || empty($departure_date)) {
            $this->Flash->error('Please fill in all required fields.');

            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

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

        $this->set(compact('flights', 'from', 'to', 'departure_date', 'passengers'));
    }

    public function search()
    {
        $query = $this->request->getQuery();

        $to = $query['to'] ?? '';

        if (empty($to)) {
            $this->Flash->error('Please enter a destination.');

            return $this->redirect(['controller' => 'Pages', 'action' => 'display', 'home']);
        }

        $flights = [
            ['airline' => 'Qantas', 'from' => 'Melbourne', 'to' => $to, 'time' => '08:00 - 10:00', 'price' => 320],
            ['airline' => 'Jetstar', 'from' => 'Sydney', 'to' => $to, 'time' => '12:00 - 14:00', 'price' => 250],
            ['airline' => 'Virgin Australia', 'from' => 'Brisbane', 'to' => $to, 'time' => '18:00 - 20:00', 'price' => 300],
        ];

        $this->set(compact('to', 'flights'));
    }
}
