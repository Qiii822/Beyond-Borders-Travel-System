<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * PackageFlights seed.
 */
class PackageFlightsSeed extends BaseSeed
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
                'flight_id' => 1,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 2,
                'package_id' => 1,
                'flight_id' => 12,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 3,
                'package_id' => 2,
                'flight_id' => 23,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 4,
                'package_id' => 2,
                'flight_id' => 31,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 5,
                'package_id' => 3,
                'flight_id' => 39,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 6,
                'package_id' => 3,
                'flight_id' => 44,
                'created' => '2026-05-01 08:00:00',
            ],
        ];

        $table = $this->table('package_flights');
        $table->insert($data)->save();
    }
}
