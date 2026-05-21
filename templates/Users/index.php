<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Users</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">View and manage all user accounts.</p>
            </div>
            <?= $this->Html->link('+ New User', ['action' => 'add'], ['class' => 'button', 'style' => 'padding: 10px 20px; white-space: nowrap;']) ?>
        </div>
    </div>

    <div style="margin-bottom: 1rem; max-width: 360px;">
        <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'index']]) ?>
        <?= $this->Form->control('search', [
            'label' => false,
            'placeholder' => '🔍  Search by email...',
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
                    <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                    <th><?= $this->Paginator->sort('roles', 'Role') ?></th>
                    <th><?= $this->Paginator->sort('created_at', 'Created') ?></th>
                    <th><?= $this->Paginator->sort('modified_at', 'Modified') ?></th>
                    <th style="text-align: right;"><?= __('Actions') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $this->Number->format($user->id) ?></td>
                        <td><?= h($user->email) ?></td>
                        <td>
                                <span class="status-badge <?= $user->roles === 'admin' ? 'status-handled' : 'status-pending' ?>">
                                    <?= h($user->roles ?? '') ?>
                                </span>
                        </td>
                        <td><?= h($user->created_at) ?></td>
                        <td><?= h($user->modified_at) ?></td>
                        <td style="text-align: right;">
                            <?= $this->Html->link('View', ['action' => 'view', $user->id], ['class' => 'btn-action btn-action-view']) ?>
                            <?= $this->Html->link('Edit', ['action' => 'edit', $user->id], ['class' => 'btn-action btn-action-success']) ?>
                            <?php if ($user->roles !== 'admin'): ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $user->id], [
                                    'method' => 'delete',
                                    'confirm' => __('Are you sure you want to delete user {0}?', $user->email),
                                    'class' => 'btn-action btn-action-danger',
                                ]) ?>
                            <?php else: ?>
                                <span class="btn-action" style="opacity:0.4; cursor:not-allowed;">Delete</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1.5rem;">
        <p style="color: #6b7280; margin: 0;"><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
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
