<?php
declare(strict_types=1);

use Migrations\BaseSeed;

/**
 * Admin seed.
 */
class AdminSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/migrations/4/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $data = [];

        $table = $this->table('admin');
        $table->insert($data)->save();
    }
}
