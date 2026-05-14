<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * PackageHotels seed.
 */
class PackageHotelsSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/5/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [
            [
                'id' => 1,
                'package_id' => 1,
                'hotel_id' => 4,
                'nights' => 4,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 2,
                'package_id' => 2,
                'hotel_id' => 7,
                'nights' => 3,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 3,
                'package_id' => 3,
                'hotel_id' => 10,
                'nights' => 5,
                'created' => '2026-05-01 08:00:00',
            ],
        ];

        $table = $this->table('package_hotels');
        $table->insert($data)->save();
    }
}
