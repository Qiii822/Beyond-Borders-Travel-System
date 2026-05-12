<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * HotelBooking Entity
 *
 * Holds hotel-specific details only (hotel, dates, room type, price).
 * All contact/status/date fields live on the parent Booking entity.
 *
 * @property int $id
 * @property int $booking_id
 * @property int $hotel_id
 * @property \Cake\I18n\Date $check_in_date
 * @property \Cake\I18n\Date $check_out_date
 * @property string|null $room_type
 * @property string $price
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Booking $booking
 * @property \App\Model\Entity\Hotel $hotel
 */
class HotelBooking extends Entity
{
    protected array $_accessible = [
        'booking_id'    => true,
        'hotel_id'      => true,
        'check_in_date' => true,
        'check_out_date'=> true,
        'room_type'     => true,
        'price'         => true,
        'created'       => true,
        'modified'      => true,
        'booking'       => true,
        'hotel'         => true,
    ];
}
