<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Package Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property string $base_price
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\BookingPackage[] $booking_packages
 * @property \App\Model\Entity\PackageFlight[] $package_flights
 * @property \App\Model\Entity\PackageHotel[] $package_hotels
 * @property \App\Model\Entity\PackageItem[] $package_items
 */
class Package extends Entity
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
        'name' => true,
        'description' => true,
        'base_price' => true,
        'image_path' => true,
        'created' => true,
        'modified' => true,
        'booking_packages' => true,
        'package_flights' => true,
        'package_hotels' => true,
        'package_items' => true,
    ];
}
