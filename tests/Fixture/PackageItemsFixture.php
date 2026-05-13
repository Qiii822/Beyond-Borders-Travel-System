<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PackageItemsFixture
 */
class PackageItemsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'package_id' => 1,
                'item_id' => 1,
                'quantity' => 1,
                'created' => '2026-05-13 10:43:50',
            ],
        ];
        parent::init();
    }
}
