<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * PackageItems Model
 *
 * @property \App\Model\Table\PackagesTable&\Cake\ORM\Association\BelongsTo $Packages
 * @property \App\Model\Table\ItemsTable&\Cake\ORM\Association\BelongsTo $Items
 *
 * @method \App\Model\Entity\PackageItem newEmptyEntity()
 * @method \App\Model\Entity\PackageItem newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageItem> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\PackageItem get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\PackageItem findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\PackageItem patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\PackageItem> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\PackageItem|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\PackageItem saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\PackageItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageItem>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageItem> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageItem>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\PackageItem>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\PackageItem> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class PackageItemsTable extends Table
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

        $this->setTable('package_items');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Packages', [
            'foreignKey' => 'package_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Items', [
            'foreignKey' => 'item_id',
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
            ->integer('item_id')
            ->notEmptyString('item_id');

        $validator
            ->integer('quantity')
            ->notEmptyString('quantity');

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
        $rules->add($rules->existsIn(['item_id'], 'Items'), ['errorField' => 'item_id']);

        return $rules;
    }
}
