<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Hotels seed.
 */
class HotelsSeed extends BaseSeed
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
                'country_id' => 9,
                'name' => 'Park Hyatt Sydney',
                'city' => 'Sydney',
                'star_rating' => 5,
                'price_per_night' => '950.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'country_id' => 9,
                'name' => 'The Langham Sydney',
                'city' => 'Sydney',
                'star_rating' => 5,
                'price_per_night' => '720.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 3,
                'country_id' => 9,
                'name' => 'Ibis Sydney Airport',
                'city' => 'Sydney',
                'star_rating' => 3,
                'price_per_night' => '180.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 4,
                'country_id' => 9,
                'name' => 'Crown Towers Melbourne',
                'city' => 'Melbourne',
                'star_rating' => 5,
                'price_per_night' => '880.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 5,
                'country_id' => 9,
                'name' => 'The Adelphi Hotel Melbourne',
                'city' => 'Melbourne',
                'star_rating' => 4,
                'price_per_night' => '320.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 6,
                'country_id' => 9,
                'name' => 'Ibis Melbourne',
                'city' => 'Melbourne',
                'star_rating' => 3,
                'price_per_night' => '150.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 7,
                'country_id' => 9,
                'name' => 'W Brisbane',
                'city' => 'Brisbane',
                'star_rating' => 5,
                'price_per_night' => '580.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 8,
                'country_id' => 9,
                'name' => 'Ovolo The Valley Brisbane',
                'city' => 'Brisbane',
                'star_rating' => 4,
                'price_per_night' => '290.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 9,
                'country_id' => 9,
                'name' => 'Ibis Brisbane',
                'city' => 'Brisbane',
                'star_rating' => 3,
                'price_per_night' => '140.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 10,
                'country_id' => 9,
                'name' => 'COMO The Treasury Perth',
                'city' => 'Perth',
                'star_rating' => 5,
                'price_per_night' => '620.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 11,
                'country_id' => 9,
                'name' => 'Alex Hotel Perth',
                'city' => 'Perth',
                'star_rating' => 4,
                'price_per_night' => '260.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
            [
                'id' => 12,
                'country_id' => 9,
                'name' => 'Ibis Perth',
                'city' => 'Perth',
                'star_rating' => 3,
                'price_per_night' => '130.00',
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ],
        ];

        $table = $this->table('hotels');
        $table->insert($data)->save();
    }
}
