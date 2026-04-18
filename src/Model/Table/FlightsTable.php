<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Flights Model
 *
 * @property \App\Model\Table\AirlinesTable&\Cake\ORM\Association\BelongsTo $Airlines
 * @property \App\Model\Table\AirportsTable&\Cake\ORM\Association\BelongsTo $DepartureAirports
 * @property \App\Model\Table\AirportsTable&\Cake\ORM\Association\BelongsTo $ArrivalAirports
 * @property \App\Model\Table\FlightBookingsTable&\Cake\ORM\Association\HasMany $FlightBookings
 *
 * @method \App\Model\Entity\Flight newEmptyEntity()
 * @method \App\Model\Entity\Flight newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Flight> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Flight get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Flight findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Flight patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Flight> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Flight|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Flight saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Flight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Flight>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Flight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Flight> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Flight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Flight>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Flight>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Flight> deleteManyOrFail(iterable $entities, array $options = [])
 */
class FlightsTable extends Table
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

        $this->setTable('flights');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Airlines', [
            'foreignKey' => 'airline_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('DepartureAirports', [
            'foreignKey' => 'departure_airport_id',
            'className' => 'Airports',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ArrivalAirports', [
            'foreignKey' => 'arrival_airport_id',
            'className' => 'Airports',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('FlightBookings', [
            'foreignKey' => 'flight_id',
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
            ->integer('airline_id')
            ->notEmptyString('airline_id');

        $validator
            ->integer('departure_airport_id')
            ->notEmptyString('departure_airport_id');

        $validator
            ->integer('arrival_airport_id')
            ->notEmptyString('arrival_airport_id');

        $validator
            ->dateTime('departure_time')
            ->requirePresence('departure_time', 'create')
            ->notEmptyDateTime('departure_time');

        $validator
            ->dateTime('arrival_time')
            ->requirePresence('arrival_time', 'create')
            ->notEmptyDateTime('arrival_time');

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
        $rules->add($rules->existsIn(['airline_id'], 'Airlines'), ['errorField' => 'airline_id']);
        $rules->add($rules->existsIn(['departure_airport_id'], 'DepartureAirports'), ['errorField' => 'departure_airport_id']);
        $rules->add($rules->existsIn(['arrival_airport_id'], 'ArrivalAirports'), ['errorField' => 'arrival_airport_id']);

        return $rules;
    }
}
