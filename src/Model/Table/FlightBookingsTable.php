<?php
// FlightBookingsTable.php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * FlightBookings Model
 *
 * Child of Bookings. Holds flight-specific details only.
 * Lead traveller contact info, status, and passengers live on the parent Booking.
 *
 * @property \App\Model\Table\BookingsTable&\Cake\ORM\Association\BelongsTo $Bookings
 * @property \App\Model\Table\FlightBookingFlightsTable&\Cake\ORM\Association\HasMany $FlightBookingFlights
 */
class FlightBookingsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('flight_bookings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Bookings', [
            'foreignKey' => 'booking_id',
            'joinType'   => 'INNER',
        ]);
        $this->hasMany('FlightBookingFlights', [
            'foreignKey' => 'booking_id',
            'dependent'  => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->integer('booking_id')
            ->notEmptyString('booking_id', 'Booking reference is required');

        $validator
            ->scalar('cabin_type')
            ->maxLength('cabin_type', 50)
            ->notEmptyString('cabin_type', 'Cabin type is required');

        $validator
            ->inList('trip_type', ['one-way', 'return'], 'Trip type must be one-way or return')
            ->notEmptyString('trip_type', 'Trip type is required');

        $validator
            ->integer('number_of_passengers')
            ->greaterThan('number_of_passengers', 0, 'Number of passengers must be greater than 0');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['booking_id'], 'Bookings'), ['errorField' => 'booking_id']);

        return $rules;
    }
}
