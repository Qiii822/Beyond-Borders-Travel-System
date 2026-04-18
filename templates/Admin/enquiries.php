<div class="admin-table-page">

    <div class="admin-dashboard-header">
        <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
        <div style="margin-top: 0.75rem;">
            <h1>Enquiries</h1>
            <p style="color: #6b7280; margin: 0;">Review incoming customer messages.</p>
        </div>
    </div>

    <div class="admin-table-card" style="margin-top: 1.5rem;">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th><?= __('ID') ?></th>
                    <th><?= __('Name') ?></th>
                    <th><?= __('Email') ?></th>
                    <th><?= __('Message') ?></th>
                    <th><?= __('Date') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($enquiries as $enquiry): ?>
                    <tr>
                        <td><?= h($enquiry->id) ?></td>
                        <td><?= h(trim(($enquiry->first_name ?? '') . ' ' . ($enquiry->last_name ?? ''))) ?></td>
                        <td><?= h($enquiry->email) ?></td>
                        <td><?= h($enquiry->message) ?></td>
                        <td><?= h($enquiry->date) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
