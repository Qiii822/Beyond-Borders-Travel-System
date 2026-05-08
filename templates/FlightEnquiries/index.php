<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Flight Enquiries</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage flight enquiries, passenger details, and booking requests.</p>
            </div>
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
    </div>

    <div class="admin-table-card">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th><?= $this->Paginator->sort('id', 'ID') ?></th>
                    <th><?= __('Name') ?></th>
                    <th><?= $this->Paginator->sort('email', 'Email') ?></th>
                    <th><?= __('Trip Type') ?></th>
                    <th><?= __('Passengers') ?></th>
                    <th><?= $this->Paginator->sort('status', 'Status') ?></th>
                    <th><?= $this->Paginator->sort('date', 'Date') ?></th>
                    <th style="text-align: right;"><?= __('Actions') ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($flightEnquiries as $flightEnquiry): ?>
                    <tr>
                        <td><?= h($flightEnquiry->id) ?></td>
                        <td><?= h(trim(($flightEnquiry->user->first_name ?? '') . ' ' . ($flightEnquiry->user->last_name ?? ''))) ?></td>
                        <td><?= h($flightEnquiry->user->email) ?></td>
                        <td><?= h(ucfirst(str_replace('-', ' ', $flightEnquiry->trip_type))) ?></td>
                        <td><?= h($flightEnquiry->number_of_passengers) ?></td>
                        <td>
                            <?php
                                $statusClasses = [
                                    'pending' => 'status-pending',
                                    'reviewing' => 'status-reviewing',
                                    'booked' => 'status-handled',
                                    'rejected' => 'status-rejected',
                                ];
                                $statusClass = $statusClasses[$flightEnquiry->status] ?? 'status-pending';
                            ?>
                            <span class="status-badge <?= $statusClass ?>"><?= h(ucfirst($flightEnquiry->status)) ?></span>
                        </td>
                        <td><?= h($flightEnquiry->date) ?></td>
                        <td style="text-align: right;">
                            <?= $this->Html->link('View', ['action' => 'manage', $flightEnquiry->id], ['class' => 'btn-action btn-action-view']) ?>
                            <?= $this->Form->postLink('Delete', ['action' => 'delete', $flightEnquiry->id], [
                                'confirm' => 'Are you sure you want to delete this flight enquiry?',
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
