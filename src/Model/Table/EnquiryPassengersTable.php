<?php
// EnquiryPassengersTable.php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class EnquiryPassengersTable extends Table
{
    /**
     * Minimum passenger age in years.
     *
     */
    private const MINIMUM_AGE = 2;

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('enquiry_passengers');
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
            ->maxLength('first_name', 50)
            ->notEmptyString('first_name', 'First name is required');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 50)
            ->notEmptyString('last_name', 'Last name is required');

        $validator
            ->date('date_of_birth', ['ymd'], 'Date of birth must be a valid date (YYYY-MM-DD)')
            ->notEmptyString('date_of_birth', 'Date of birth is required')
            ->add('date_of_birth', 'notFuture', [
                'rule' => function ($value): bool {
                    try {
                        $dob   = new \DateTimeImmutable($value);
                        $today = new \DateTimeImmutable('today');
                    } catch (\Exception) {
                        // Unparseable value — let the date() rule above handle it.
                        return true;
                    }
                    return $dob <= $today;
                },
                'message' => 'Date of birth cannot be in the future.',
                // skipWhenEmpty replaces the manual `if (!$value) return true` guards
                'skipWhenEmpty' => true,
            ])
            ->add('date_of_birth', 'minimumAge', [
                'rule' => function ($value): bool {
                    try {
                        $dob = new \DateTimeImmutable($value);
                    } catch (\Exception) {
                        return true;
                    }
                    $age = (new \DateTimeImmutable('today'))->diff($dob)->y;
                    return $age >= self::MINIMUM_AGE;
                },
                'message'       => 'Passenger must be at least ' . self::MINIMUM_AGE . ' years old.',
                'skipWhenEmpty' => true,
            ]);

        $validator
            ->inList('gender', ['male', 'female', 'prefer not to say'], 'Invalid gender selection')
            ->notEmptyString('gender', 'Gender is required');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['enquiry_id'], 'FlightEnquiries'), ['errorField' => 'enquiry_id']);

        return $rules;
    }
}
