<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Package> $packages
 */
?>
<div class="admin-table-page">
    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Packages</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage travel packages, pricing, and details.</p>
            </div>
            <?= $this->Html->link('+ New Package', ['action' => 'add'], ['class' => 'btn-action btn-action-edit']) ?>
        </div>
    </div>

    <div style="margin-bottom: 1rem; max-width: 360px;">
        <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'index']]) ?>
        <?= $this->Form->control('search', [
            'label' => false,
            'placeholder' => '🔍  Search by name...',
            'value' => $this->request->getQuery('search'),
            'class' => 'form-control',
        ]) ?>
        <?= $this->Form->end() ?>
        <?php if ($this->request->getQuery('search')): ?>
            <?= $this->Html->link('✕ Clear', ['action' => 'index'], ['class' => 'btn-action btn-action-view', 'style' => 'margin-top: 0.5rem; display: inline-block;']) ?>
        <?php endif; ?>
    </div>

    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                        <th><?= $this->Paginator->sort('name', 'Name') ?></th>
                        <th><?= __('Description') ?></th>
                        <th><?= $this->Paginator->sort('base_price', 'Base Price') ?></th>
                        <th><?= $this->Paginator->sort('created', 'Created') ?></th>
                        <th><?= $this->Paginator->sort('modified', 'Modified') ?></th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($packages as $package): ?>
                    <tr>
                        <td><?= h($package->id) ?></td>
                        <td><?= h($package->name) ?></td>
                        <td style="max-width: 280px;">
                            <?php if ($package->description): ?>
                                <span style="font-size: 0.9rem;"><?= h($this->Text->truncate($package->description, 80)) ?></span>
                            <?php else: ?>
                                <span style="color: #9ca3af; font-size: 0.9rem;">—</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $this->Number->format($package->base_price) ?></td>
                        <td><?= h($package->created) ?></td>
                        <td><?= h($package->modified) ?></td>
                        <td style="text-align: right;">
                            <?= $this->Html->link('View', ['action' => 'view', $package->id], ['class' => 'btn-action btn-action-view']) ?>
                            <?= $this->Html->link('Edit', ['action' => 'edit', $package->id], ['class' => 'btn-action btn-action-edit']) ?>
                            <?= $this->Form->postLink('Delete', ['action' => 'delete', $package->id], [
                                'confirm' => __('Are you sure you want to delete # {0}?', $package->id),
                                'class' => 'btn-action btn-action-danger',
                            ]) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
        <p style="color: #6b7280; margin: 0;">
            <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?>
        </p>
        <nav>
            <ul class="pagination mb-0">
                <?= $this->Paginator->first('<<') ?>
                <?= $this->Paginator->prev('<') ?>
                <?= $this->Paginator->numbers() ?>
                <?= $this->Paginator->next('>') ?>
                <?= $this->Paginator->last('>>') ?>
            </ul>
        </nav>
    </div>
</div>
