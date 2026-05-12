<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\HotelBookingsController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\HotelBookingsController Test Case
 *
 * @link \App\Controller\HotelBookingsController
 */
class HotelBookingsControllerTest extends TestCase
{
    use IntegrationTestTrait;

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
     * Test index method
     *
     * @return void
     * @link \App\Controller\HotelBookingsController::index()
     */
    public function testIndex(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test add method
     *
     * @return void
     * @link \App\Controller\HotelBookingsController::add()
     */
    public function testAdd(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test delete method
     *
     * @return void
     * @link \App\Controller\HotelBookingsController::delete()
     */
    public function testDelete(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
