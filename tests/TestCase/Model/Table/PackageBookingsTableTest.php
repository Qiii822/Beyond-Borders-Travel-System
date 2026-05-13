<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PackageBookingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PackageBookingsTable Test Case
 */
class PackageBookingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PackageBookingsTable
     */
    protected $PackageBookings;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PackageBookings',
        'app.Bookings',
        'app.Packages',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('PackageBookings') ? [] : ['className' => PackageBookingsTable::class];
        $this->PackageBookings = $this->getTableLocator()->get('PackageBookings', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PackageBookings);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PackageBookingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PackageBookingsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
