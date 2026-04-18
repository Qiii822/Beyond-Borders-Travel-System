<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Airlines Model
 *
 * @property \App\Model\Table\FlightsTable&\Cake\ORM\Association\HasMany $Flights
 *
 * @method \App\Model\Entity\Airline newEmptyEntity()
 * @method \App\Model\Entity\Airline newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Airline> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Airline get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Airline findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Airline patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Airline> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Airline|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Airline saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Airline>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Airline>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Airline>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Airline> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Airline>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Airline>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Airline>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Airline> deleteManyOrFail(iterable $entities, array $options = [])
 */
class AirlinesTable extends Table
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

        $this->setTable('airlines');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('Flights', [
            'foreignKey' => 'airline_id',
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('code')
            ->maxLength('code', 2)
            ->requirePresence('code', 'create')
            ->notEmptyString('code');

        return $validator;
    }
}
