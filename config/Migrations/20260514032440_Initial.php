<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class Initial extends BaseMigration
{
    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-up-method
     *
     * @return void
     */
    public function up(): void
    {
        $this->table('airlines')
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('code', 'char', [
                'default' => null,
                'limit' => 2,
                'null' => false,
            ])
            ->create();

        $this->table('airports')
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('city', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('country_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('code', 'char', [
                'default' => null,
                'limit' => 3,
                'null' => false,
            ])
            ->addIndex(
                $this->index('country_id')
                    ->setName('country_id')
            )
            ->create();

        $this->table('booking_passengers')
            ->addColumn('booking_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('first_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('last_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('date_of_birth', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('gender', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('booking_id')
                    ->setName('booking_id')
            )
            ->create();

        $this->table('bookings')
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('first_name', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('last_name', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 254,
                'null' => false,
            ])
            ->addColumn('phone', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => 'unpaid',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('special_requests', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('date', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->create();

        $this->table('countries')
            ->addColumn('iso_code', 'char', [
                'default' => null,
                'limit' => 2,
                'null' => false,
            ])
            ->addColumn('country_name', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('continent', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('enquiries')
            ->addColumn('user_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('first_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('last_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('message', 'text', [
                'collation' => 'utf8mb4_unicode_ci',
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => 'pending',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('date', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('user_id')
                    ->setName('user_id')
            )
            ->create();

        $this->table('flight_booking_flights')
            ->addColumn('booking_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('outbound_flight_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('return_flight_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('outbound_airline_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('outbound_departure_airport', 'char', [
                'default' => null,
                'limit' => 3,
                'null' => true,
            ])
            ->addColumn('outbound_arrival_airport', 'char', [
                'default' => null,
                'limit' => 3,
                'null' => true,
            ])
            ->addColumn('outbound_departure_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('outbound_arrival_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('outbound_price', 'decimal', [
                'default' => null,
                'null' => true,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('return_airline_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('return_departure_airport', 'char', [
                'default' => null,
                'limit' => 3,
                'null' => true,
            ])
            ->addColumn('return_arrival_airport', 'char', [
                'default' => null,
                'limit' => 3,
                'null' => true,
            ])
            ->addColumn('return_departure_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('return_arrival_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('return_price', 'decimal', [
                'default' => null,
                'null' => true,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('booking_id')
                    ->setName('booking_id')
            )
            ->addIndex(
                $this->index('outbound_flight_id')
                    ->setName('outbound_flight_id')
            )
            ->addIndex(
                $this->index('return_flight_id')
                    ->setName('return_flight_id')
            )
            ->create();

        $this->table('flight_bookings')
            ->addColumn('booking_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('cabin_type', 'string', [
                'default' => null,
                'limit' => 50,
                'null' => false,
            ])
            ->addColumn('trip_type', 'string', [
                'default' => 'return',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('number_of_passengers', 'integer', [
                'default' => '1',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('booking_id')
                    ->setName('booking_id')
            )
            ->create();

        $this->table('flights')
            ->addColumn('airline_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('departure_airport_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('arrival_airport_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('departure_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('arrival_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addIndex(
                $this->index('airline_id')
                    ->setName('airline_id')
            )
            ->addIndex(
                $this->index('departure_airport_id')
                    ->setName('departure_airport_id')
            )
            ->addIndex(
                $this->index('arrival_airport_id')
                    ->setName('arrival_airport_id')
            )
            ->create();

        $this->table('hotel_bookings')
            ->addColumn('booking_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hotel_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('check_in_date', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('check_out_date', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('room_type', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('booking_id')
                    ->setName('booking_id')
            )
            ->addIndex(
                $this->index('hotel_id')
                    ->setName('hotel_id')
            )
            ->create();

        $this->table('hotels')
            ->addColumn('country_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('city', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('star_rating', 'boolean', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('price_per_night', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('country_id')
                    ->setName('country_id')
            )
            ->create();

        $this->table('items')
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('category', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->create();

        $this->table('package_bookings')
            ->addColumn('booking_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('package_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('check_in_date', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('check_out_date', 'date', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('number_of_passengers', 'integer', [
                'default' => '1',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('booking_id')
                    ->setName('booking_id')
            )
            ->addIndex(
                $this->index('package_id')
                    ->setName('package_id')
            )
            ->create();

        $this->table('package_flights')
            ->addColumn('package_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('flight_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('package_id')
                    ->setName('package_id')
            )
            ->addIndex(
                $this->index('flight_id')
                    ->setName('flight_id')
            )
            ->create();

        $this->table('package_hotels')
            ->addColumn('package_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('hotel_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('nights', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('package_id')
                    ->setName('package_id')
            )
            ->addIndex(
                $this->index('hotel_id')
                    ->setName('hotel_id')
            )
            ->create();

        $this->table('package_items')
            ->addColumn('package_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('item_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('quantity', 'integer', [
                'default' => '1',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('package_id')
                    ->setName('package_id')
            )
            ->addIndex(
                $this->index('item_id')
                    ->setName('item_id')
            )
            ->create();

        $this->table('packages')
            ->addColumn('name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('base_price', 'decimal', [
                'default' => null,
                'null' => false,
                'precision' => 10,
                'scale' => 2,
            ])
            ->addColumn('created', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('image_path', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->create();

        $this->table('users')
            ->addColumn('first_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('last_name', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('date_of_birth', 'date', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('gender', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('phone_number', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('password', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('created_at', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('roles', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('profile_photo', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('nonce', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('nonce_expiry', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addIndex(
                $this->index('email')
                    ->setName('email')
                    ->setType('unique')
            )
            ->create();

        $this->table('airports')
            ->addForeignKey(
                $this->foreignKey('country_id')
                    ->setReferencedTable('countries')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_airports_countries')
            )
            ->update();

        $this->table('booking_passengers')
            ->addForeignKey(
                $this->foreignKey('booking_id')
                    ->setReferencedTable('bookings')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_booking_passengers_bookings')
            )
            ->update();

        $this->table('bookings')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_bookings_users')
            )
            ->update();

        $this->table('enquiries')
            ->addForeignKey(
                $this->foreignKey('user_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_enquiries_users')
            )
            ->update();

        $this->table('flight_booking_flights')
            ->addForeignKey(
                $this->foreignKey('outbound_flight_id')
                    ->setReferencedTable('flights')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flight_booking_flights_outbound')
            )
            ->addForeignKey(
                $this->foreignKey('booking_id')
                    ->setReferencedTable('flight_bookings')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flight_booking_flights_flight_bookings')
            )
            ->addForeignKey(
                $this->foreignKey('return_flight_id')
                    ->setReferencedTable('flights')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flight_booking_flights_return')
            )
            ->update();

        $this->table('flight_bookings')
            ->addForeignKey(
                $this->foreignKey('booking_id')
                    ->setReferencedTable('bookings')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flight_bookings_bookings')
            )
            ->update();

        $this->table('flights')
            ->addForeignKey(
                $this->foreignKey('arrival_airport_id')
                    ->setReferencedTable('airports')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flights_arrival_airport')
            )
            ->addForeignKey(
                $this->foreignKey('airline_id')
                    ->setReferencedTable('airlines')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flights_airline')
            )
            ->addForeignKey(
                $this->foreignKey('departure_airport_id')
                    ->setReferencedTable('airports')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flights_departure_airport')
            )
            ->update();

        $this->table('hotel_bookings')
            ->addForeignKey(
                $this->foreignKey('hotel_id')
                    ->setReferencedTable('hotels')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_hotel_bookings_hotels')
            )
            ->addForeignKey(
                $this->foreignKey('booking_id')
                    ->setReferencedTable('bookings')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_hotel_bookings_bookings')
            )
            ->update();

        $this->table('hotels')
            ->addForeignKey(
                $this->foreignKey('country_id')
                    ->setReferencedTable('countries')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_hotels_countries')
            )
            ->update();

        $this->table('package_bookings')
            ->addForeignKey(
                $this->foreignKey('package_id')
                    ->setReferencedTable('packages')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_packages_package_bookings.package_id')
            )
            ->addForeignKey(
                $this->foreignKey('booking_id')
                    ->setReferencedTable('bookings')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_bookings_package_bookings.booking_id')
            )
            ->update();

        $this->table('package_flights')
            ->addForeignKey(
                $this->foreignKey('package_id')
                    ->setReferencedTable('packages')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_packages_package_flights.package_id')
            )
            ->addForeignKey(
                $this->foreignKey('flight_id')
                    ->setReferencedTable('flights')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_flights_package_flights.flight_id')
            )
            ->update();

        $this->table('package_hotels')
            ->addForeignKey(
                $this->foreignKey('package_id')
                    ->setReferencedTable('packages')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_packages_package_hotels.package_id')
            )
            ->addForeignKey(
                $this->foreignKey('hotel_id')
                    ->setReferencedTable('hotels')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_hotels_package_hotels.hotel_id')
            )
            ->update();

        $this->table('package_items')
            ->addForeignKey(
                $this->foreignKey('package_id')
                    ->setReferencedTable('packages')
                    ->setReferencedColumns('id')
                    ->setDelete('CASCADE')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_packages_package_items.package_id')
            )
            ->addForeignKey(
                $this->foreignKey('item_id')
                    ->setReferencedTable('items')
                    ->setReferencedColumns('id')
                    ->setDelete('RESTRICT')
                    ->setUpdate('RESTRICT')
                    ->setName('fk_items_package_items.item_id')
            )
            ->update();
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/en/migrations.html#the-down-method
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('airports')
            ->dropForeignKey(
                'country_id'
            )->save();

        $this->table('booking_passengers')
            ->dropForeignKey(
                'booking_id'
            )->save();

        $this->table('bookings')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('enquiries')
            ->dropForeignKey(
                'user_id'
            )->save();

        $this->table('flight_booking_flights')
            ->dropForeignKey(
                'outbound_flight_id'
            )
            ->dropForeignKey(
                'booking_id'
            )
            ->dropForeignKey(
                'return_flight_id'
            )->save();

        $this->table('flight_bookings')
            ->dropForeignKey(
                'booking_id'
            )->save();

        $this->table('flights')
            ->dropForeignKey(
                'arrival_airport_id'
            )
            ->dropForeignKey(
                'airline_id'
            )
            ->dropForeignKey(
                'departure_airport_id'
            )->save();

        $this->table('hotel_bookings')
            ->dropForeignKey(
                'hotel_id'
            )
            ->dropForeignKey(
                'booking_id'
            )->save();

        $this->table('hotels')
            ->dropForeignKey(
                'country_id'
            )->save();

        $this->table('package_bookings')
            ->dropForeignKey(
                'package_id'
            )
            ->dropForeignKey(
                'booking_id'
            )->save();

        $this->table('package_flights')
            ->dropForeignKey(
                'package_id'
            )
            ->dropForeignKey(
                'flight_id'
            )->save();

        $this->table('package_hotels')
            ->dropForeignKey(
                'package_id'
            )
            ->dropForeignKey(
                'hotel_id'
            )->save();

        $this->table('package_items')
            ->dropForeignKey(
                'package_id'
            )
            ->dropForeignKey(
                'item_id'
            )->save();

        $this->table('airlines')->drop()->save();
        $this->table('airports')->drop()->save();
        $this->table('booking_passengers')->drop()->save();
        $this->table('bookings')->drop()->save();
        $this->table('countries')->drop()->save();
        $this->table('enquiries')->drop()->save();
        $this->table('flight_booking_flights')->drop()->save();
        $this->table('flight_bookings')->drop()->save();
        $this->table('flights')->drop()->save();
        $this->table('hotel_bookings')->drop()->save();
        $this->table('hotels')->drop()->save();
        $this->table('items')->drop()->save();
        $this->table('package_bookings')->drop()->save();
        $this->table('package_flights')->drop()->save();
        $this->table('package_hotels')->drop()->save();
        $this->table('package_items')->drop()->save();
        $this->table('packages')->drop()->save();
        $this->table('users')->drop()->save();
    }
}
