<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * PackageBookings seed.
 */
class PackageBookingsSeed extends BaseSeed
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
                'booking_id' => 6,
                'package_id' => 1,
                'check_in_date' => '2026-05-27',
                'check_out_date' => '2026-05-31',
                'number_of_passengers' => 2,
                'price' => '1499.00',
                'created' => '2026-05-01 08:00:00',
                'modified' => '2026-05-01 08:00:00',
            ],
        ];

        $table = $this->table('package_bookings');
        $table->insert($data)->save();
    }
}
