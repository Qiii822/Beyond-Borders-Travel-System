<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Flight Entity
 *
 * @property int $id
 * @property int $airline_id
 * @property int $departure_airport_id
 * @property int $arrival_airport_id
 * @property \Cake\I18n\DateTime $departure_time
 * @property \Cake\I18n\DateTime $arrival_time
 * @property string $price
 *
 * @property \App\Model\Entity\Airline $airline
 * @property \App\Model\Entity\DepartureAirport $departure_airport
 * @property \App\Model\Entity\ArrivalAirport $arrival_airport
 * @property \App\Model\Entity\FlightBooking[] $flight_bookings
 */
class Flight extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'airline_id' => true,
        'departure_airport_id' => true,
        'arrival_airport_id' => true,
        'departure_time' => true,
        'arrival_time' => true,
        'price' => true,
        'airline' => true,
        'departure_airport' => true,
        'arrival_airport' => true,
        'flight_bookings' => true,
    ];
}
