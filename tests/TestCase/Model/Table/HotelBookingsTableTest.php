<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\HotelBookingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\HotelBookingsTable Test Case
 */
class HotelBookingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\HotelBookingsTable
     */
    protected $HotelBookings;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.HotelBookings',
        'app.Users',
        'app.Hotels',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('HotelBookings') ? [] : ['className' => HotelBookingsTable::class];
        $this->HotelBookings = $this->getTableLocator()->get('HotelBookings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->HotelBookings);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\HotelBookingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\HotelBookingsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
