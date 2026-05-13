<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PackageFlights Model
 *
 * @property \App\Model\Table\PackagesTable&\Cake\ORM\Association\BelongsTo $Packages
 * @property \App\Model\Table\FlightsTable&\Cake\ORM\Association\BelongsTo $Flights
 *
 * @method \App\Model\Entity\PackageFlight newEmptyEntity()
 * @method \App\Model\Entity\PackageFlight newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageFlight> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PackageFlight get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PackageFlight findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PackageFlight patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageFlight> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PackageFlight|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PackageFlight saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PackageFlight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageFlight>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageFlight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageFlight> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageFlight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageFlight>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageFlight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageFlight> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PackageFlightsTable extends Table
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

        $this->setTable('package_flights');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Packages', [
            'foreignKey' => 'package_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Flights', [
            'foreignKey' => 'flight_id',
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
            ->integer('package_id')
            ->notEmptyString('package_id');

        $validator
            ->integer('flight_id')
            ->notEmptyString('flight_id');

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
        $rules->add($rules->existsIn(['package_id'], 'Packages'), ['errorField' => 'package_id']);
        $rules->add($rules->existsIn(['flight_id'], 'Flights'), ['errorField' => 'flight_id']);

        return $rules;
    }
}
