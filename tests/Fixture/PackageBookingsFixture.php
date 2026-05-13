<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * PackageBookingsFixture
 */
class PackageBookingsFixture extends TestFixture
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
                'booking_id' => 1,
                'package_id' => 1,
                'check_in_date' => '2026-05-13',
                'check_out_date' => '2026-05-13',
                'number_of_passengers' => 1,
                'price' => 1.5,
                'created' => '2026-05-13 10:44:43',
                'modified' => '2026-05-13 10:44:43',
            ],
        ];
        parent::init();
    }
}
