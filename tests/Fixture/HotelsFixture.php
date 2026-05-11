<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * HotelsFixture
 */
class HotelsFixture extends TestFixture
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
                'country_id' => 1,
                'name' => 'Lorem ipsum dolor sit amet',
                'city' => 'Lorem ipsum dolor sit amet',
                'star_rating' => 1,
                'price_per_night' => 1.5,
                'created' => '2026-05-11 14:14:59',
                'modified' => '2026-05-11 14:14:59',
            ],
        ];
        parent::init();
    }
}
