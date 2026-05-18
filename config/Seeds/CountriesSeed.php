<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Countries seed.
 */
class CountriesSeed extends BaseSeed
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
                'id' => 9,
                'iso_code' => 'AU',
                'country_name' => 'Australia',
                'continent' => 'oceania',
            ],
        ];

        $table = $this->table('countries');
        $table->insert($data)->save();
    }
}
