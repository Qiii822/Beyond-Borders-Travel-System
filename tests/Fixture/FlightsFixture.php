<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * FlightsFixture
 */
class FlightsFixture extends TestFixture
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
                'airline_id' => 1,
                'departure_airport_id' => 1,
                'arrival_airport_id' => 1,
                'departure_time' => '2026-04-17 21:11:49',
                'arrival_time' => '2026-04-17 21:11:49',
                'price' => 1.5,
            ],
        ];
        parent::init();
    }
}
