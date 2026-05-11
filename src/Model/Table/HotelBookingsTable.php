<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * HotelBookings Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\HotelsTable&\Cake\ORM\Association\BelongsTo $Hotels
 *
 * @method \App\Model\Entity\HotelBooking newEmptyEntity()
 * @method \App\Model\Entity\HotelBooking newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\HotelBooking> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\HotelBooking get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\HotelBooking findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\HotelBooking patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\HotelBooking> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\HotelBooking|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\HotelBooking saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\HotelBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HotelBooking>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HotelBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HotelBooking> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HotelBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HotelBooking>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\HotelBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\HotelBooking> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HotelBookingsTable extends Table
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

        $this->setTable('hotel_bookings');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('Hotels', [
            'foreignKey' => 'hotel_id',
            'joinType' => 'INNER',
        ]);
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
            ->integer('user_id')
            ->allowEmptyString('user_id');

        $validator
            ->integer('hotel_id')
            ->notEmptyString('hotel_id');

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
            ->scalar('status')
            ->notEmptyString('status');

        $validator
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        $validator
            ->scalar('special_requests')
            ->allowEmptyString('special_requests');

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
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['hotel_id'], 'Hotels'), ['errorField' => 'hotel_id']);

        return $rules;
    }
}
