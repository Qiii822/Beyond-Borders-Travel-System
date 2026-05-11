<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class FlightBookingFlight extends Entity
{
    protected array $_accessible = [
        'booking_id' => true,
        'outbound_flight_id' => true,
        'return_flight_id' => true,
        'outbound_airline_name' => true,
        'outbound_departure_airport' => true,
        'outbound_arrival_airport' => true,
        'outbound_departure_time' => true,
        'outbound_arrival_time' => true,
        'outbound_price' => true,
        'return_airline_name' => true,
        'return_departure_airport' => true,
        'return_arrival_airport' => true,
        'return_departure_time' => true,
        'return_arrival_time' => true,
        'return_price' => true,
        'created' => true,
    ];
}
