<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class FlightEnquiryFlightsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('flight_enquiry_flights');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('FlightEnquiries', [
            'foreignKey' => 'enquiry_id',
        ]);
        $this->belongsTo('Flights', [
            'foreignKey' => 'outbound_flight_id',
        ]);
        $this->belongsTo('ReturnFlights', [
            'className' => 'Flights',
            'foreignKey' => 'return_flight_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('id')
            ->allowEmptyString('id', null, 'create');

        $validator
            ->integer('enquiry_id')
            ->notEmptyString('enquiry_id', 'Enquiry is required');

        $validator
            ->integer('outbound_flight_id')
            ->allowEmptyString('outbound_flight_id');

        $validator
            ->integer('return_flight_id')
            ->allowEmptyString('return_flight_id');

        $validator
            ->scalar('outbound_airline_name')
            ->maxLength('outbound_airline_name', 255)
            ->allowEmptyString('outbound_airline_name');

        $validator
            ->scalar('outbound_departure_airport')
            ->maxLength('outbound_departure_airport', 3)
            ->allowEmptyString('outbound_departure_airport');

        $validator
            ->scalar('outbound_arrival_airport')
            ->maxLength('outbound_arrival_airport', 3)
            ->allowEmptyString('outbound_arrival_airport');

        $validator
            ->dateTime('outbound_departure_time')
            ->allowEmptyDateTime('outbound_departure_time');

        $validator
            ->dateTime('outbound_arrival_time')
            ->allowEmptyDateTime('outbound_arrival_time');

        $validator
            ->decimal('outbound_price')
            ->allowEmptyString('outbound_price');

        $validator
            ->scalar('return_airline_name')
            ->maxLength('return_airline_name', 255)
            ->allowEmptyString('return_airline_name');

        $validator
            ->scalar('return_departure_airport')
            ->maxLength('return_departure_airport', 3)
            ->allowEmptyString('return_departure_airport');

        $validator
            ->scalar('return_arrival_airport')
            ->maxLength('return_arrival_airport', 3)
            ->allowEmptyString('return_arrival_airport');

        $validator
            ->dateTime('return_departure_time')
            ->allowEmptyDateTime('return_departure_time');

        $validator
            ->dateTime('return_arrival_time')
            ->allowEmptyDateTime('return_arrival_time');

        $validator
            ->decimal('return_price')
            ->allowEmptyString('return_price');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['enquiry_id'], 'FlightEnquiries'), ['errorField' => 'enquiry_id']);

        return $rules;
    }
}
