<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Booking> $bookings
 */
?>
<div class="admin-table-page">
    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Bookings</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Manage booking requests, customer details, and status updates.</p>
            </div>
        </div>
    </div>

    <div style="margin-bottom: 1rem; max-width: 360px;">
        <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'index']]) ?>
    <?= $this->Form->control('search', [
        'label' => false,
        'placeholder' => '🔍  Search by name, email, or status...',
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
                        <th><?= __('Type') ?></th>
                        <th><?= __('Summary') ?></th>
                        <th><?= __('Status') ?></th>
                        <th><?= __('Date') ?></th>
                        <th><?= __('Created') ?></th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <?php
                            $hasFlights = !empty($booking->flight_bookings);
                            $hasHotels = !empty($booking->hotel_bookings);

                            if ($hasFlights && $hasHotels) {
                                $typeLabel = 'Flight + Hotel';
                                $typeBadge = 'type-combined';
                            } elseif ($hasFlights) {
                                $typeLabel = 'Flight';
                                $typeBadge = 'type-flight';
                            } elseif ($hasHotels) {
                                $typeLabel = 'Hotel';
                                $typeBadge = 'type-hotel';
                            } else {
                                $typeLabel = 'Booking';
                                $typeBadge = 'type-other';
                            }

                            $summaryParts = [];
                            foreach ($booking->flight_bookings as $fb) {
                                $flights = $fb->flight_booking_flights ?? [];
                                if (!empty($flights)) {
                                    $f = $flights[0];
                                    if (!empty($f->outbound_departure_airport) && !empty($f->outbound_arrival_airport)) {
                                        $summaryParts[] = h($f->outbound_departure_airport) . ' → ' . h($f->outbound_arrival_airport)
                                            . ' (' . h(ucfirst(str_replace('-', ' ', $fb->trip_type))) . ', ' . h(ucfirst($fb->cabin_type)) . ')';
                                    }
                                }
                            }
                            foreach ($booking->hotel_bookings as $hb) {
                                if ($hb->hasValue('hotel')) {
                                    $nights = !empty($hb->check_in_date) && !empty($hb->check_out_date)
                                        ? $hb->check_out_date->diff($hb->check_in_date)->days
                                        : null;
                                    $summaryParts[] = h($hb->hotel->name)
                                        . ($nights !== null ? ', ' . $nights . ' night' . ($nights !== 1 ? 's' : '') : '');
                                }
                            }
                            $summary = implode(' &bull; ', $summaryParts);
                        ?>
                        <tr>
                            <td><?= h($booking->id) ?></td>
                            <td><?= h(trim(($booking->first_name ?? '') . ' ' . ($booking->last_name ?? ''))) ?></td>
                            <td><span class="booking-type-badge <?= $typeBadge ?>"><?= h($typeLabel) ?></span></td>
                            <td style="max-width: 280px;">
                                <?php if ($summary): ?>
                                    <span style="font-size: 0.9rem;"><?= $summary ?></span>
                                <?php else: ?>
                                    <span style="color: #9ca3af; font-size: 0.9rem;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                    $statusClasses = [
                                        'pending' => 'status-pending',
                                        'reviewing' => 'status-reviewing',
                                        'booked' => 'status-handled',
                                        'rejected' => 'status-rejected',
                                    ];
                                    $statusClass = $statusClasses[strtolower($booking->status ?? '')] ?? 'status-pending';
                                ?>
                                <span class="status-badge <?= $statusClass ?>"><?= h(ucfirst($booking->status ?? 'Pending')) ?></span>
                            </td>
                            <td><?= h($booking->date) ?></td>
                            <td><?= h($booking->created) ?></td>
                            <td style="text-align: right;">
                                <?= $this->Html->link('Manage', ['action' => 'manage', $booking->id], ['class' => 'btn-action btn-action-view']) ?>
                                <?= $this->Form->postLink('Delete', ['action' => 'delete', $booking->id], [
                                    'confirm' => 'Are you sure you want to delete this booking?',
                                    'class' => 'btn-action btn-action-danger',
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <style>
    .booking-type-badge {
        display: inline-block;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .type-flight   { background: #dbeafe; color: #1d4ed8; }
    .type-hotel    { background: #fef3c7; color: #92400e; }
    .type-combined { background: #ede9fe; color: #5b21b6; }
    .type-other    { background: #f3f4f6; color: #374151; }
    </style>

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
