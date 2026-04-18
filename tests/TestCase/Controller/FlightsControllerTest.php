<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\FlightsController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\FlightsController Test Case
 *
 * @link \App\Controller\FlightsController
 */
class FlightsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Flights',
        'app.Airlines',
        'app.DepartureAirports',
        'app.ArrivalAirports',
        'app.FlightBookings',
    ];

    /**
     * Test results method
     *
     * @return void
     * @link \App\Controller\FlightsController::results()
     */
    public function testResults(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test search method
     *
     * @return void
     * @link \App\Controller\FlightsController::search()
     */
    public function testSearch(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test airportSuggestions method
     *
     * @return void
     * @link \App\Controller\FlightsController::airportSuggestions()
     */
    public function testAirportSuggestions(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
