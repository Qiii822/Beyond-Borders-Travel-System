<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Bookings seed.
 */
class BookingsSeed extends BaseSeed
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
                'user_id' => 1,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'testuser123@gmail.com',
                'phone' => '0444444444',
                'status' => 'paid',
                'special_requests' => 'Trip away!',
                'date' => '2026-04-23 00:22:49',
                'created' => '2026-04-23 00:22:49',
                'modified' => '2026-04-23 00:22:49',
            ],
            [
                'id' => 2,
                'user_id' => 1,
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'testuser123@gmail.com',
                'phone' => '0444444444',
                'status' => 'paid',
                'special_requests' => NULL,
                'date' => '2026-04-23 00:22:49',
                'created' => '2026-04-23 00:22:49',
                'modified' => '2026-04-23 00:22:49',
            ],
            [
                'id' => 3,
                'user_id' => 3,
                'first_name' => 'James',
                'last_name' => 'Nguyen',
                'email' => 'james.nguyen@email.com',
                'phone' => '0412345678',
                'status' => 'paid',
                'special_requests' => 'High floor room preferred.',
                'date' => '2026-05-01 09:00:00',
                'created' => '2026-05-01 09:00:00',
                'modified' => '2026-05-01 09:00:00',
            ],
            [
                'id' => 4,
                'user_id' => 4,
                'first_name' => 'Sarah',
                'last_name' => 'Mitchell',
                'email' => 'sarah.mitchell@email.com',
                'phone' => '0423456789',
                'status' => 'paid',
                'special_requests' => 'Early check-in requested.',
                'date' => '2026-05-02 11:00:00',
                'created' => '2026-05-02 11:00:00',
                'modified' => '2026-05-02 11:00:00',
            ],
            [
                'id' => 5,
                'user_id' => 5,
                'first_name' => 'David',
                'last_name' => 'Chen',
                'email' => 'david.chen@email.com',
                'phone' => '0434567890',
                'status' => 'paid',
                'special_requests' => NULL,
                'date' => '2026-05-03 08:00:00',
                'created' => '2026-05-03 08:00:00',
                'modified' => '2026-05-03 08:00:00',
            ],
            [
                'id' => 6,
                'user_id' => 6,
                'first_name' => 'Michael',
                'last_name' => 'Patel',
                'email' => 'michael.patel@email.com',
                'phone' => '0456789012',
                'status' => 'paid',
                'special_requests' => 'Anniversary, flowers please.',
                'date' => '2026-05-04 10:00:00',
                'created' => '2026-05-04 10:00:00',
                'modified' => '2026-05-04 10:00:00',
            ],
        ];

        $table = $this->table('bookings');
        $table->insert($data)->save();
    }
}
