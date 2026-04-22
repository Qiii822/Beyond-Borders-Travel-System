<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Users Model
 *
 * @method \App\Model\Entity\User newEmptyEntity()
 * @method \App\Model\Entity\User newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\User> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\User get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\User findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\User patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\User> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\User|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\User saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\User>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\User> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class UsersTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('users');
        $this->setDisplayField('email');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->addBehavior('CanAuthenticate');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->email('email')
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Email is required');

        $validator
            ->scalar('first_name')
            ->maxLength('first_name', 50)
            ->requirePresence('first_name', 'create')
            ->notEmptyString('first_name', 'First name is required');

        $validator
            ->scalar('last_name')
            ->maxLength('last_name', 50)
            ->requirePresence('last_name', 'create')
            ->notEmptyString('last_name', 'Last name is required');

        $validator
            ->scalar('password')
            ->requirePresence('password', 'create')
            ->notEmptyString('password', 'Password is required')
            ->minLength('password', 8, 'Password must be at least 8 characters')
            ->add('password', 'containsUpper', [
                'rule' => function ($value) {
                    return (bool)preg_match('/[A-Z]/', $value);
                },
                'message' => 'Password must contain at least one uppercase letter',
            ])
            ->add('password', 'containsLower', [
                'rule' => function ($value) {
                    return (bool)preg_match('/[a-z]/', $value);
                },
                'message' => 'Password must contain at least one lowercase letter',
            ])
            ->add('password', 'containsNumber', [
                'rule' => function ($value) {
                    return (bool)preg_match('/[0-9]/', $value);
                },
                'message' => 'Password must contain at least one number',
            ]);


        $validator
            ->date('date_of_birth')
            ->allowEmptyDate('date_of_birth')
            ->add('date_of_birth', 'notFuture', [
                'rule' => function ($value) {
                    if (!$value) {
                        return true;
                    }
                    return $value <= date('Y-m-d');
                },
                'message' => 'Date of birth cannot be in the future.'
            ])
            ->add('date_of_birth', 'minimumAge', [
                'rule' => function ($value) {
                    if (!$value) {
                        return true;
                    }
                    $dob = new \DateTime($value);
                    $today = new \DateTime();
                    $age = $today->diff($dob)->y;
                    return $age >= 18;
                },
                'message' => 'You must be at least 18 years old.'
            ]);

        $validator
            ->scalar('phone_number')
            ->allowEmptyString('phone_number')
            ->add('phone_number', 'validAustralianPhone', [
                'rule' => function ($value) {
                    if (!$value) {
                        return true;
                    }
                    // Remove spaces
                    $phone = preg_replace('/\s+/', '', $value);
                    // Check if matches Australian format: 0[2-4,7-8]xxxxxxxx (10 digits)
                    return preg_match('/^0[2-4,7-8]\d{8}$/', $phone) === 1;
                },
                'message' => 'Phone number must be a valid Australian number (10 digits starting with 04, 03, 02, 07, or 08).'
            ]);

        $validator
            ->scalar('gender')
            ->requirePresence('gender', 'create')
            ->notEmptyString('gender', 'Gender is required');

        $validator
            ->scalar('password_confirm')
            ->requirePresence('password_confirm', 'create')
            ->notEmptyString('password_confirm', 'Please retype your password')
            ->add('password_confirm', 'match', [
                'rule' => function ($value, $context) {
                    return isset($context['data']['password']) && $value === $context['data']['password'];
                },
                'message' => 'Passwords do not match',
            ]);

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email']), ['errorField' => 'email']);

        return $rules;
    }
}
