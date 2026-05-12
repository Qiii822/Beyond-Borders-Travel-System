<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Booking Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $phone
 * @property string $status
 * @property string|null $special_requests
 * @property \Cake\I18n\DateTime $date
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\BookingPassenger[] $booking_passengers
 * @property \App\Model\Entity\FlightBookingFlight[] $flight_booking_flights
 * @property \App\Model\Entity\FlightBooking[] $flight_bookings
 * @property \App\Model\Entity\HotelBooking[] $hotel_bookings
 */
class Booking extends Entity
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
        'user_id' => true,
        'first_name' => true,
        'last_name' => true,
        'email' => true,
        'phone' => true,
        'status' => true,
        'special_requests' => true,
        'date' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'booking_passengers' => true,
        'flight_booking_flights' => true,
        'flight_bookings' => true,
        'hotel_bookings' => true,
    ];
}
