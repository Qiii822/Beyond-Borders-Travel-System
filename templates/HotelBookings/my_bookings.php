<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\HotelBooking> $hotelBookings
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to My Account', ['controller' => 'Users', 'action' => 'profile'], ['class' => 'back-link']) ?>
        <div style="margin-top: 0.75rem;">
            <h1 style="margin: 0; color: #0B1F3B;">My Hotel Bookings</h1>
            <p style="color: #6b7280; margin: 0.25rem 0 0;">View and track your hotel booking requests.</p>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <?php if (empty($hotelBookings) || count($hotelBookings) === 0): ?>
        <div class="admin-table-card" style="text-align: center; padding: 3rem 2rem;">
            <p style="color: #6b7280; font-size: 1.1rem; margin-bottom: 1.5rem;">You have no hotel bookings yet.</p>
            <?= $this->Html->link('Search Hotels', ['controller' => 'Pages', 'action' => 'display', 'home'], ['class' => 'primary-btn']) ?>
        </div>
    <?php else: ?>
        <div class="admin-table-card" style="padding: 0; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th><?= __('ID') ?></th>
                        <th><?= __('Hotel') ?></th>
                        <th><?= __('Check-in') ?></th>
                        <th><?= __('Check-out') ?></th>
                        <th><?= __('Room Type') ?></th>
                        <th><?= __('Status') ?></th>
                        <th><?= __('Price') ?></th>
                        <th style="text-align: right;"><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($hotelBookings as $hotelBooking): ?>
                        <tr>
                            <td style="color: #6b7280;">#<?= h($hotelBooking->id) ?></td>
                            <td><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->name) : 'N/A' ?></td>
                            <td><?= h($hotelBooking->check_in_date) ?></td>
                            <td><?= h($hotelBooking->check_out_date) ?></td>
                            <td><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></td>
                            <td>
                                <?php
                                    $statusClasses = [
                                        'pending'   => 'status-pending',
                                        'reviewing' => 'status-reviewing',
                                        'booked'    => 'status-handled',
                                        'rejected'  => 'status-rejected',
                                    ];
                                    $statusClass = $statusClasses[$hotelBooking->status] ?? 'status-pending';
                                ?>
                                <span class="status-badge <?= $statusClass ?>"><?= h(ucfirst($hotelBooking->status)) ?></span>
                            </td>
                            <td><?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</td>
                            <td style="text-align: right;">
                                <?= $this->Html->link('View Details', ['action' => 'view', $hotelBooking->id], ['class' => 'btn-action btn-action-view']) ?>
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
