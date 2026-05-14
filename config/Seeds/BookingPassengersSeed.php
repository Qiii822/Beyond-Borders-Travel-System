<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * BookingPassengers seed.
 */
class BookingPassengersSeed extends BaseSeed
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
                'first_name' => 'John',
                'last_name' => 'Doe',
                'date_of_birth' => '1996-10-17',
                'gender' => 'male',
                'created' => '2026-04-23 00:22:50',
            ],
            [
                'id' => 2,
                'booking_id' => 1,
                'first_name' => 'Jane',
                'last_name' => 'Doe',
                'date_of_birth' => '1980-02-11',
                'gender' => 'female',
                'created' => '2026-04-23 00:22:50',
            ],
        ];

        $table = $this->table('booking_passengers');
        $table->insert($data)->save();
    }
}
