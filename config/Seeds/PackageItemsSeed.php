<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * PackageItems seed.
 */
class PackageItemsSeed extends BaseSeed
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
                'package_id' => 1,
                'item_id' => 1,
                'quantity' => 2,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 2,
                'package_id' => 2,
                'item_id' => 2,
                'quantity' => 1,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 3,
                'package_id' => 2,
                'item_id' => 3,
                'quantity' => 2,
                'created' => '2026-05-01 08:00:00',
            ],
            [
                'id' => 4,
                'package_id' => 3,
                'item_id' => 4,
                'quantity' => 1,
                'created' => '2026-05-01 08:00:00',
            ],
        ];

        $table = $this->table('package_items');
        $table->insert($data)->save();
    }
}
