<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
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

        $this->belongsTo('Users');
        $this->hasMany('EnquiryGuests', [
            'foreignKey' => 'enquiry_id',
            'dependent' => true,
        ]);
        $this->hasMany('FlightEnquiryFlights', [
            'foreignKey' => 'enquiry_id',
            'dependent' => true,
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 255)
            ->notEmptyString('first_name', 'First name is required');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 255)
            ->notEmptyString('last_name', 'Last name is required');

        $validator
            ->email('email', false, 'Please provide a valid email address')
            ->notEmptyString('email', 'Email is required');

        $validator
            ->scalar('cabin_type')
            ->maxLength('cabin_type', 50)
            ->notEmptyString('cabin_type', 'Cabin type is required');

        $validator
            ->inList('trip_type', ['one-way', 'return'], 'Trip type must be one-way or return');

        $validator
            ->integer('number_of_passengers')
            ->greaterThan('number_of_passengers', 0, 'Number of passengers must be greater than 0');

        $validator
            ->inList('status', ['pending', 'reviewing', 'booked', 'rejected'], 'Invalid status');

        $validator
            ->scalar('special_requests')
            ->allowEmptyString('special_requests');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
