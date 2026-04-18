<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Airport> $airports
 */
?>
<div class="airports index content">
    <?= $this->Html->link(__('New Airport'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Airports') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('name') ?></th>
                    <th><?= $this->Paginator->sort('city') ?></th>
                    <th><?= $this->Paginator->sort('country_id') ?></th>
                    <th><?= $this->Paginator->sort('code') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($airports as $airport): ?>
                <tr>
                    <td><?= $this->Number->format($airport->id) ?></td>
                    <td><?= h($airport->name) ?></td>
                    <td><?= h($airport->city) ?></td>
                    <td><?= $airport->hasValue('country') ? $this->Html->link($airport->country->country_name, ['controller' => 'Countries', 'action' => 'view', $airport->country->id]) : '' ?></td>
                    <td><?= h($airport->code) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $airport->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $airport->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $airport->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $airport->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>