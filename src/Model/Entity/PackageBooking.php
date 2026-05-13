<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * PackageBooking Entity
 *
 * @property int $id
 * @property int $booking_id
 * @property int $package_id
 * @property \Cake\I18n\Date $check_in_date
 * @property \Cake\I18n\Date $check_out_date
 * @property int $number_of_passengers
 * @property string $price
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Booking $booking
 * @property \App\Model\Entity\Package $package
 */
class PackageBooking extends Entity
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
        'booking_id' => true,
        'package_id' => true,
        'check_in_date' => true,
        'check_out_date' => true,
        'number_of_passengers' => true,
        'price' => true,
        'created' => true,
        'modified' => true,
        'booking' => true,
        'package' => true,
    ];
}
