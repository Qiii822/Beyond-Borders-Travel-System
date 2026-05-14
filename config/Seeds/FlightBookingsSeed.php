<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * FlightBookings seed.
 */
class FlightBookingsSeed extends BaseSeed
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
                'booking_id' => 1,
                'cabin_type' => 'ECONOMY',
                'trip_type' => 'return',
                'number_of_passengers' => 2,
                'created' => '2026-04-23 00:22:49',
                'modified' => '2026-04-23 00:22:49',
            ],
        ];

        $table = $this->table('flight_bookings');
        $table->insert($data)->save();
    }
}
