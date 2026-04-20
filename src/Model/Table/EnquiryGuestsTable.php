<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class EnquiryGuestsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('enquiry_guests');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('FlightEnquiries', [
            'foreignKey' => 'enquiry_id',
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
            ->date('date_of_birth', ['ymd'], 'Invalid date format')
            ->notEmptyString('date_of_birth', 'Date of birth is required');

        $validator
            ->inList('gender', ['male', 'female', 'prefer not to say'], 'Invalid gender selection');

        $validator
            ->scalar('seat_preference')
            ->maxLength('seat_preference', 50)
            ->allowEmptyString('seat_preference');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['enquiry_id'], 'FlightEnquiries'), ['errorField' => 'enquiry_id']);

        return $rules;
    }
}
