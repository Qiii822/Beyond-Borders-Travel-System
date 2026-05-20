<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Enquiries</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage customer messages and update enquiry status.</p>
            </div>
            <?= $this->Html->link('+ New Enquiry', ['action' => 'add'], ['class' => 'button', 'style' => 'padding: 10px 20px; white-space: nowrap;']) ?>
        </div>
    </div>

    <div style="margin-bottom: 1rem; max-width: 360px;">
        <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'index']]) ?>
        <?= $this->Form->control('search', [
            'label' => false,
            'placeholder' => '🔍  Search by name or email...',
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
                    <th><?= __('Name') ?></th>
                    <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                    <th><?= $this->Paginator->sort('date', 'Date') ?></th>
                    <th><?= $this->Paginator->sort('email_sent', 'Status') ?></th>
                    <th style="text-align: right;"><?= __('Actions') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($enquiries as $enquiry): ?>
                    <tr>
                        <td><?= h($enquiry->id) ?></td>
                        <td><?= h(trim(($enquiry->first_name ?? '') . ' ' . ($enquiry->last_name ?? ''))) ?></td>
                        <td><?= h($enquiry->email) ?></td>
                        <td><?= h($enquiry->date) ?></td>
                        <td>
                            <?php if (!empty($enquiry->email_sent)): ?>
                                <span class="status-badge status-handled">Handled</span>
                            <?php else: ?>
                                <span class="status-badge status-pending">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td style="text-align: right;">
                            <?= $this->Html->link('View', ['action' => 'view', $enquiry->id], ['class' => 'btn-action btn-action-view']) ?>
                            <?php if (empty($enquiry->email_sent)): ?>
                                <?= $this->Form->postLink('Mark Sent', ['action' => 'mark', $enquiry->id], [
                                    'class' => 'btn-action btn-action-success',
                                    'confirm' => 'Mark this enquiry as handled?',
                                ]) ?>
                            <?php else: ?>
                                <span class="status-badge status-handled">Done</span>
                            <?php endif; ?>
                            <?= $this->Form->postLink('Delete', ['action' => 'delete', $enquiry->id], [
                                'confirm' => 'Are you sure you want to delete this enquiry?',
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
