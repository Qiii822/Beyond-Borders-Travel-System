<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Airports seed.
 */
class AirportsSeed extends BaseSeed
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
                'id' => 91,
                'name' => 'Sydney Kingsford Smith Airport',
                'city' => 'Sydney',
                'country_id' => 9,
                'code' => 'SYD',
            ],
            [
                'id' => 92,
                'name' => 'Melbourne Airport',
                'city' => 'Melbourne',
                'country_id' => 9,
                'code' => 'MEL',
            ],
            [
                'id' => 93,
                'name' => 'Brisbane Airport',
                'city' => 'Brisbane',
                'country_id' => 9,
                'code' => 'BNE',
            ],
            [
                'id' => 94,
                'name' => 'Perth Airport',
                'city' => 'Perth',
                'country_id' => 9,
                'code' => 'PER',
            ],
        ];

        $table = $this->table('airports');
        $table->insert($data)->save();
    }
}
