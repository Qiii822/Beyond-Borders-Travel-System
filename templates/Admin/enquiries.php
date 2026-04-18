<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3">Admin: Enquiries</h1>
            <p class="text-muted mb-0">Review incoming customer messages.</p>
        </div>
        <?= $this->Html->link('Back to Dashboard', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="card shadow-sm">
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
