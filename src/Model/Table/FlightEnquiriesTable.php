<?php
// FlightEnquiriesTable.php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class FlightEnquiriesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('flight_enquiries');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType'   => 'LEFT',
        ]);
        $this->hasMany('EnquiryPassengers', [
            'foreignKey' => 'enquiry_id',
            'dependent'  => true,
        ]);
        $this->hasMany('FlightEnquiryFlights', [
            'foreignKey' => 'enquiry_id',
            'dependent'  => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        // -------------------------
        // Lead traveller
        // -------------------------

        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 50)
            ->notEmptyString('first_name', 'First name is required');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 50)
            ->notEmptyString('last_name', 'Last name is required');

        $validator
            ->email('email', false, 'A valid email address is required')
            ->maxLength('email', 254)
            ->notEmptyString('email', 'Email is required');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 20)
            ->notEmptyString('phone', 'Phone number is required')
            ->add('phone', 'australianPhone', [
                'rule'    => fn($value) => (bool)preg_match('/^0[2-478][0-9]{8}$/', preg_replace('/\s+/', '', $value)),
                'message' => 'Phone must be a valid Australian number (10 digits, starting 02–04 or 07–08).',
            ]);

        // -------------------------
        // Booking details
        // -------------------------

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

        $validator
            ->inList('status', ['pending', 'reviewing', 'booked', 'rejected'], 'Invalid status')
            ->notEmptyString('status', 'Status is required');

        $validator
            ->scalar('special_requests')
            ->allowEmptyString('special_requests');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        // allowNullableNullValue permits guest submissions where user_id is null.
        // Without this, the existsIn rule rejects any enquiry from an unauthenticated user.
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField'             => 'user_id',
            'allowNullableNullValue' => true,
        ]);

        return $rules;
    }
}