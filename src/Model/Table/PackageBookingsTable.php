<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PackageBookings Model
 *
 * @property \App\Model\Table\BookingsTable&\Cake\ORM\Association\BelongsTo $Bookings
 * @property \App\Model\Table\PackagesTable&\Cake\ORM\Association\BelongsTo $Packages
 *
 * @method \App\Model\Entity\PackageBooking newEmptyEntity()
 * @method \App\Model\Entity\PackageBooking newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageBooking> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PackageBooking get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PackageBooking findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PackageBooking patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageBooking> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PackageBooking|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PackageBooking saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PackageBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageBooking>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageBooking> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageBooking>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageBooking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageBooking> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PackageBookingsTable extends Table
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

        $this->setTable('package_bookings');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Bookings', [
            'foreignKey' => 'booking_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Packages', [
            'foreignKey' => 'package_id',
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
            ->integer('booking_id')
            ->notEmptyString('booking_id');

        $validator
            ->integer('package_id')
            ->notEmptyString('package_id');

        $validator
            ->date('check_in_date')
            ->requirePresence('check_in_date', 'create')
            ->notEmptyDate('check_in_date');

        $validator
            ->date('check_out_date')
            ->requirePresence('check_out_date', 'create')
            ->notEmptyDate('check_out_date');

        $validator
            ->integer('number_of_passengers')
            ->notEmptyString('number_of_passengers');

        $validator
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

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
        $rules->add($rules->existsIn(['booking_id'], 'Bookings'), ['errorField' => 'booking_id']);
        $rules->add($rules->existsIn(['package_id'], 'Packages'), ['errorField' => 'package_id']);

        return $rules;
    }
}
