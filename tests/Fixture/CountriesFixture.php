<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CountriesFixture
 */
class CountriesFixture extends TestFixture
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
                'iso_code' => '',
                'country_name' => 'Lorem ipsum dolor sit amet',
                'continent' => 'Lorem ipsum dolor sit amet',
            ],
        ];
        parent::init();
    }
}
