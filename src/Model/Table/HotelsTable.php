<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Hotels Model
 *
 * @property \App\Model\Table\CountriesTable&\Cake\ORM\Association\BelongsTo $Countries
 * @property \App\Model\Table\HotelBookingsTable&\Cake\ORM\Association\HasMany $HotelBookings
 *
 * @method \App\Model\Entity\Hotel newEmptyEntity()
 * @method \App\Model\Entity\Hotel newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Hotel> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Hotel get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Hotel findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Hotel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Hotel> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Hotel|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Hotel saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Hotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Hotel>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Hotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Hotel> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Hotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Hotel>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Hotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Hotel> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class HotelsTable extends Table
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
        $this->getSchema()->setColumnType('star_rating', 'integer');

        $this->setTable('hotels');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Countries', [
            'foreignKey' => 'country_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('HotelBookings', [
            'foreignKey' => 'hotel_id',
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
            ->integer('country_id')
            ->notEmptyString('country_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('city')
            ->maxLength('city', 255)
            ->requirePresence('city', 'create')
            ->notEmptyString('city');

        $validator
            ->integer('star_rating')
            ->allowEmptyString('star_rating');

        $validator
            ->decimal('price_per_night')
            ->requirePresence('price_per_night', 'create')
            ->notEmptyString('price_per_night');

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
        $rules->add($rules->existsIn(['country_id'], 'Countries'), ['errorField' => 'country_id']);

        return $rules;
    }
}
