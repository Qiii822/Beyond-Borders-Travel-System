<?php
declare(strict_types=1);

use Migrations\AbstractSeed;

class AllSeeder extends AbstractSeed
{
    /**
     * 
     * Dependencies are run in order — respect foreign keys.
     *
     */
    public function getDependencies(): array
    {
        return [
            'CountriesSeed',
            'AirlinesSeed',
            'UsersSeed',
            'AirportsSeed',
            'FlightsSeed',
            'HotelsSeed',
            'ItemsSeed',
            'PackagesSeed',
            'PackageFlightsSeed',
            'PackageHotelsSeed',
            'PackageItemsSeed',
            'EnquiriesSeed',
            'BookingsSeed',
            'FlightBookingsSeed',
            'FlightBookingFlightsSeed',
            'BookingPassengersSeed',
            'HotelBookingsSeed',
            'PackageBookingsSeed',
        ];
    }

    public function run(): void
    {
    }
}