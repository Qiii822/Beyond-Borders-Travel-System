<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Packages seed.
 */
class PackagesSeed extends BaseSeed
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
                'name' => 'Sydney City Explorer',
                'description' => 'Discover Sydney and Melbourne with return domestic flights plus a 4-night Melbourne hotel stay.',
                'base_price' => '1499.00',
                'created' => '2026-05-01 08:00:00',
                'modified' => '2026-05-01 08:00:00',
                'image_path' => NULL,
            ],
            [
                'id' => 2,
                'name' => 'Brisbane Beach Break',
                'description' => 'Return flights to Brisbane plus a relaxing 3-night beachfront hotel stay and local voucher items.',
                'base_price' => '1299.00',
                'created' => '2026-05-01 08:00:00',
                'modified' => '2026-05-01 08:00:00',
                'image_path' => NULL,
            ],
            [
                'id' => 3,
                'name' => 'Perth Outback Adventure',
                'description' => 'Return flights to Perth plus adventure add-ons and optional guided experience items.',
                'base_price' => '1899.00',
                'created' => '2026-05-01 08:00:00',
                'modified' => '2026-05-01 08:00:00',
                'image_path' => NULL,
            ],
        ];

        $table = $this->table('packages');
        $table->insert($data)->save();
    }
}
