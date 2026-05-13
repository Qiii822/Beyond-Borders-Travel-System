<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PackageHotels Model
 *
 * @property \App\Model\Table\PackagesTable&\Cake\ORM\Association\BelongsTo $Packages
 * @property \App\Model\Table\HotelsTable&\Cake\ORM\Association\BelongsTo $Hotels
 *
 * @method \App\Model\Entity\PackageHotel newEmptyEntity()
 * @method \App\Model\Entity\PackageHotel newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageHotel> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PackageHotel get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PackageHotel findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PackageHotel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageHotel> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PackageHotel|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PackageHotel saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PackageHotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageHotel>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageHotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageHotel> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageHotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageHotel>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageHotel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageHotel> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PackageHotelsTable extends Table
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

        $this->setTable('package_hotels');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Packages', [
            'foreignKey' => 'package_id',
            'joinType' => 'INNER',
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
            ->integer('package_id')
            ->notEmptyString('package_id');

        $validator
            ->integer('hotel_id')
            ->notEmptyString('hotel_id');

        $validator
            ->integer('nights')
            ->requirePresence('nights', 'create')
            ->notEmptyString('nights');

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
        $rules->add($rules->existsIn(['hotel_id'], 'Hotels'), ['errorField' => 'hotel_id']);

        return $rules;
    }
}
