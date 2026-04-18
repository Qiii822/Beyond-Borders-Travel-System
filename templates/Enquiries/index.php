<div class="admin-table-page">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1>Enquiries</h1>
            <p class="text-muted">Manage customer messages and update enquiry status.</p>
        </div>
        <?= $this->Html->link('New Enquiry', ['action' => 'add'], ['class' => 'btn btn-primary']) ?>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th><?= __('ID') ?></th>
                    <th><?= __('Name') ?></th>
                    <th><?= __('Email') ?></th>
                    <th><?= __('Date') ?></th>
                    <th><?= __('Status') ?></th>
                    <th class="text-end"><?= __('Actions') ?></th>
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
                            <span class="badge bg-success">Handled</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <?= $this->Html->link('View', ['action' => 'view', $enquiry->id], ['class' => 'btn btn-sm btn-outline-primary me-1']) ?>
                        <?php if (empty($enquiry->email_sent)): ?>
                            <?= $this->Html->link('Mark Sent', ['action' => 'mark', $enquiry->id], ['class' => 'btn btn-sm btn-outline-success me-1']) ?>
                        <?php else: ?>
                            <span class="badge bg-secondary">Done</span>
                        <?php endif; ?>
                        <?= $this->Form->postLink('Delete', ['action' => 'delete', $enquiry->id], [
                            'confirm' => 'Are you sure you want to delete this enquiry?',
                            'class' => 'btn btn-sm btn-outline-danger',
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <p class="mb-0"><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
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
