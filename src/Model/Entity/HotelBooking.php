<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * HotelBooking Entity
 *
 * @property int $id
 * @property int|null $user_id
 * @property int $hotel_id
 * @property \Cake\I18n\Date $check_in_date
 * @property \Cake\I18n\Date $check_out_date
 * @property string|null $room_type
 * @property string $status
 * @property string $price
 * @property string|null $special_requests
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Hotel $hotel
 */
class HotelBooking extends Entity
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
        'hotel_id' => true,
        'check_in_date' => true,
        'check_out_date' => true,
        'room_type' => true,
        'status' => true,
        'price' => true,
        'special_requests' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'hotel' => true,
    ];
}
