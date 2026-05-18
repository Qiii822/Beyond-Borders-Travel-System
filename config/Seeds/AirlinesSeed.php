<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Airlines seed.
 */
class AirlinesSeed extends BaseSeed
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
                'name' => 'Qantas',
                'code' => 'QF',
            ],
            [
                'id' => 2,
                'name' => 'Jetstar Airways',
                'code' => 'JQ',
            ],
            [
                'id' => 3,
                'name' => 'Virgin Australia',
                'code' => 'VA',
            ],
        ];

        $table = $this->table('airlines');
        $table->insert($data)->save();
    }
}
