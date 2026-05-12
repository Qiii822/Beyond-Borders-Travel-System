<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * FlightBooking Entity
 *
 * Holds flight-specific details only (cabin type, trip type, passenger count).
 * All contact/status/date fields live on the parent Booking entity.
 *
 * @property int $id
 * @property int $booking_id
 * @property string $cabin_type
 * @property string $trip_type
 * @property int $number_of_passengers
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Booking $booking
 * @property \App\Model\Entity\FlightBookingFlight[] $flight_booking_flights
 */
class FlightBooking extends Entity
{
    protected array $_accessible = [
        'booking_id'           => true,
        'cabin_type'           => true,
        'trip_type'            => true,
        'number_of_passengers' => true,
        'created'              => true,
        'modified'             => true,
        'booking'              => true,
        'flight_booking_flights' => true,
    ];
}
