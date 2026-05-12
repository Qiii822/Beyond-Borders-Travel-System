<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * HotelBookings Model
 *
 * Child of Bookings. Holds hotel-specific details only.
 * Lead traveller contact info and status live on the parent Booking.
 *
 * @property \App\Model\Table\BookingsTable&\Cake\ORM\Association\BelongsTo $Bookings
 * @property \App\Model\Table\HotelsTable&\Cake\ORM\Association\BelongsTo $Hotels
 */
class HotelBookingsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('hotel_bookings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Bookings', [
            'foreignKey' => 'booking_id',
            'joinType'   => 'INNER',
        ]);
        $this->belongsTo('Hotels', [
            'foreignKey' => 'hotel_id',
            'joinType'   => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('booking_id')
            ->notEmptyString('booking_id', 'Booking reference is required');

        $validator
            ->integer('hotel_id')
            ->notEmptyString('hotel_id', 'Hotel is required');

        $validator
            ->date('check_in_date')
            ->requirePresence('check_in_date', 'create')
            ->notEmptyDate('check_in_date');

        $validator
            ->date('check_out_date')
            ->requirePresence('check_out_date', 'create')
            ->notEmptyDate('check_out_date');

        $validator
            ->scalar('room_type')
            ->maxLength('room_type', 255)
            ->allowEmptyString('room_type');

        $validator
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['booking_id'], 'Bookings'), ['errorField' => 'booking_id']);
        $rules->add($rules->existsIn(['hotel_id'], 'Hotels'), ['errorField' => 'hotel_id']);

        return $rules;
    }
}
