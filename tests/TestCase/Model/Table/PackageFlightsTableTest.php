<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PackageFlightsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PackageFlightsTable Test Case
 */
class PackageFlightsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PackageFlightsTable
     */
    protected $PackageFlights;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PackageFlights',
        'app.Packages',
        'app.Flights',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('PackageFlights') ? [] : ['className' => PackageFlightsTable::class];
        $this->PackageFlights = $this->getTableLocator()->get('PackageFlights', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PackageFlights);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PackageFlightsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PackageFlightsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
