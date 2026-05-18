<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * HotelBookings seed.
 */
class HotelBookingsSeed extends BaseSeed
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
                'booking_id' => 2,
                'hotel_id' => 1,
                'check_in_date' => '2026-04-27',
                'check_out_date' => '2026-05-01',
                'room_type' => 'Deluxe King',
                'price' => '3800.00',
                'created' => '2026-04-23 00:22:49',
                'modified' => '2026-04-23 00:22:49',
            ],
            [
                'id' => 2,
                'booking_id' => 3,
                'hotel_id' => 4,
                'check_in_date' => '2026-05-10',
                'check_out_date' => '2026-05-14',
                'room_type' => 'Superior King',
                'price' => '3520.00',
                'created' => '2026-05-01 09:00:00',
                'modified' => '2026-05-01 09:00:00',
            ],
            [
                'id' => 3,
                'booking_id' => 4,
                'hotel_id' => 7,
                'check_in_date' => '2026-05-15',
                'check_out_date' => '2026-05-18',
                'room_type' => 'Queen Room',
                'price' => '1740.00',
                'created' => '2026-05-02 11:00:00',
                'modified' => '2026-05-02 11:00:00',
            ],
            [
                'id' => 4,
                'booking_id' => 5,
                'hotel_id' => 3,
                'check_in_date' => '2026-06-01',
                'check_out_date' => '2026-06-03',
                'room_type' => 'Standard Twin',
                'price' => '360.00',
                'created' => '2026-05-03 08:00:00',
                'modified' => '2026-05-03 08:00:00',
            ],
            [
                'id' => 5,
                'booking_id' => 6,
                'hotel_id' => 10,
                'check_in_date' => '2026-06-10',
                'check_out_date' => '2026-06-15',
                'room_type' => 'Deluxe King',
                'price' => '3100.00',
                'created' => '2026-05-04 10:00:00',
                'modified' => '2026-05-04 10:00:00',
            ],
        ];

        $table = $this->table('hotel_bookings');
        $table->insert($data)->save();
    }
}
