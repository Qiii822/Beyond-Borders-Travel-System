<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\FlightEnquiry> $flightEnquiries
 */
?>
<div class="account-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to My Account', ['controller' => 'Users', 'action' => 'profile'], ['class' => 'back-link']) ?>
        <div style="margin-top: 0.75rem;">
            <h1 style="margin: 0; color: #0B1F3B;">My Flight Enquiries</h1>
            <p style="color: #6b7280; margin: 0.25rem 0 0;">View and track your flight booking enquiries.</p>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <?php if (empty($flightEnquiries) || count($flightEnquiries) === 0): ?>
        <div class="account-table-card" style="text-align: center; padding: 3rem 2rem;">
            <p style="color: #6b7280; font-size: 1.1rem; margin-bottom: 1.5rem;">You have no flight enquiries yet.</p>
            <?= $this->Html->link('Search Flights', ['controller' => 'Pages', 'action' => 'display', 'home'], ['class' => 'primary-btn']) ?>
        </div>
    <?php else: ?>
        <div class="account-table-card" style="padding: 0; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th><?= __('ID') ?></th>
                        <th><?= __('Trip Type') ?></th>
                        <th><?= __('Passengers') ?></th>
                        <th><?= __('Cabin') ?></th>
                        <th><?= __('Status') ?></th>
                        <th><?= __('Date Submitted') ?></th>
                        <th style="text-align: right;"><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($flightEnquiries as $flightEnquiry): ?>
                        <tr>
                            <td style="color: #6b7280;">#<?= h($flightEnquiry->id) ?></td>
                            <td><?= h(ucfirst(str_replace('-', ' ', $flightEnquiry->trip_type))) ?></td>
                            <td><?= h($flightEnquiry->number_of_passengers) ?></td>
                            <td><?= h(ucfirst($flightEnquiry->cabin_type)) ?></td>
                            <td>
                                <?php
                                    $statusClasses = [
                                        'pending'   => 'status-pending',
                                        'reviewing' => 'status-reviewing',
                                        'booked'    => 'status-handled',
                                        'rejected'  => 'status-rejected',
                                    ];
                                    $statusClass = $statusClasses[$flightEnquiry->status] ?? 'status-pending';
                                ?>
                                <span class="status-badge <?= $statusClass ?>"><?= h(ucfirst($flightEnquiry->status)) ?></span>
                            </td>
                            <td><?= h($flightEnquiry->date) ?></td>
                            <td style="text-align: right;">
                                <?= $this->Html->link('View Details', ['action' => 'view', $flightEnquiry->id], ['class' => 'btn-action btn-action-view']) ?>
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
    <?php endif; ?>

</div>