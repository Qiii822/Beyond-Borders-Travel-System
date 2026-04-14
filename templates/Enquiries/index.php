<div class="admin-table-page">
    <div class="admin-table-header">
        <div>
            <h1>Enquiries</h1>
            <p>Manage customer messages and update enquiry status.</p>
        </div>

        <?= $this->Html->link('New Enquiry', ['action' => 'add'], ['class' => 'primary-btn']) ?>
    </div>

    <div class="admin-table-card">
        <table class="admin-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Date</th>
                <th>Status</th>
                <th class="actions-column">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($enquiries as $enquiry): ?>
                <tr>
                    <td><?= h($enquiry->id) ?></td>
                    <td><?= h(($enquiry->first_name ?? '') . ' ' . ($enquiry->last_name ?? '')) ?></td>
                    <td><?= h($enquiry->email) ?></td>
                    <td><?= h($enquiry->date) ?></td>
                    <td>
                        <?php if (!empty($enquiry->email_sent)): ?>
                            <span class="status-badge status-read">Handled</span>
                        <?php else: ?>
                            <span class="status-badge status-unread">Pending</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions-column">
                        <div class="action-buttons">
                            <?= $this->Html->link('View', ['action' => 'view', $enquiry->id], ['class' => 'action-btn action-view']) ?>

                            <?php if (empty($enquiry->email_sent)): ?>
                                <?= $this->Html->link('Mark Sent', ['action' => 'mark', $enquiry->id], ['class' => 'action-btn action-mark']) ?>
                            <?php else: ?>
                                <span class="action-btn action-disabled">Done</span>
                            <?php endif; ?>

                            <?= $this->Form->postLink(
                                'Delete',
                                ['action' => 'delete', $enquiry->id],
                                [
                                    'confirm' => 'Are you sure you want to delete this enquiry?',
                                    'class' => 'action-btn action-delete',
                                ]
                            ) ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="admin-pagination">
            <?= $this->Paginator->first('<<') ?>
            <?= $this->Paginator->prev('<') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next('>') ?>
            <?= $this->Paginator->last('>>') ?>
        </div>
    </div>
</div>
