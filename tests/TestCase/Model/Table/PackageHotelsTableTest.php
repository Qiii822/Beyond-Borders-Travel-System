<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PackageHotelsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PackageHotelsTable Test Case
 */
class PackageHotelsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PackageHotelsTable
     */
    protected $PackageHotels;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.PackageHotels',
        'app.Packages',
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
        $config = $this->getTableLocator()->exists('PackageHotels') ? [] : ['className' => PackageHotelsTable::class];
        $this->PackageHotels = $this->getTableLocator()->get('PackageHotels', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->PackageHotels);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\PackageHotelsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\PackageHotelsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
