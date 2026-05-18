<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * FlightBookingFlights seed.
 */
class FlightBookingFlightsSeed extends BaseSeed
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
                'outbound_flight_id' => 332,
                'return_flight_id' => 643,
                'outbound_airline_name' => 'Qantas',
                'outbound_departure_airport' => 'MEL',
                'outbound_arrival_airport' => 'SYD',
                'outbound_departure_time' => '2026-04-27 06:30:00',
                'outbound_arrival_time' => '2026-04-27 08:05:00',
                'outbound_price' => '195.00',
                'return_airline_name' => 'Qantas',
                'return_departure_airport' => 'SYD',
                'return_arrival_airport' => 'MEL',
                'return_departure_time' => '2026-05-01 08:30:00',
                'return_arrival_time' => '2026-05-01 10:00:00',
                'return_price' => '199.00',
                'created' => '2026-04-23 00:22:50',
            ],
        ];

        $table = $this->table('flight_booking_flights');
        $table->insert($data)->save();
    }
}
