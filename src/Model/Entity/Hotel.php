<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Hotel Entity
 *
 * @property int $id
 * @property int $country_id
 * @property string $name
 * @property string $city
 * @property bool|null $star_rating
 * @property string $price_per_night
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Country $country
 * @property \App\Model\Entity\HotelBooking[] $hotel_bookings
 */
class Hotel extends Entity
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
        'country_id' => true,
        'name' => true,
        'city' => true,
        'star_rating' => true,
        'price_per_night' => true,
        'created' => true,
        'modified' => true,
        'country' => true,
        'hotel_bookings' => true,
    ];
}
