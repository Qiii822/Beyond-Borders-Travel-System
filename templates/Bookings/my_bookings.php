<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\Booking> $bookings
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to My Account', ['controller' => 'Users', 'action' => 'profile'], ['class' => 'back-link']) ?>
        <div style="margin-top: 0.75rem;">
            <h1 style="margin: 0; color: #0B1F3B;">My Bookings</h1>
            <p style="color: #6b7280; margin: 0.25rem 0 0;">All your travel bookings in one place.</p>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <div style="margin-bottom: 1rem; max-width: 360px;">
        <?= $this->Form->create(null, ['type' => 'get', 'url' => ['action' => 'myBookings']]) ?>
        <?= $this->Form->control('search', [
            'label' => false,
            'placeholder' => '🔍  Search by type or status...',
            'value' => $this->request->getQuery('search'),
            'class' => 'form-control',
        ]) ?>
        <?= $this->Form->end() ?>
        <?php if ($this->request->getQuery('search')): ?>
            <?= $this->Html->link('✕ Clear', ['action' => 'myBookings'], ['class' => 'btn-action btn-action-view', 'style' => 'margin-top: 0.5rem; display: inline-block;']) ?>
        <?php endif; ?>
    </div>

    <?php if (empty($bookings) || count($bookings) === 0): ?>
        <div class="admin-table-card" style="text-align: center; padding: 3rem 2rem;">
            <p style="color: #6b7280; font-size: 1.1rem; margin-bottom: 1.5rem;">You have no bookings yet.</p>
            <?= $this->Html->link('Start Planning', ['controller' => 'Pages', 'action' => 'display', 'home'], ['class' => 'primary-btn']) ?>
        </div>
    <?php else: ?>
        <div class="admin-table-card" style="padding: 0; overflow: hidden;">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th><?= __('Booking') ?></th>
                        <th><?= __('Type') ?></th>
                        <th><?= __('Summary') ?></th>
                        <th><?= __('Status') ?></th>
                        <th><?= __('Date Submitted') ?></th>
                        <th style="text-align: right;"><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <?php
                            // Determine booking type label and summary line
                            $hasFlights  = !empty($booking->flight_bookings);
                            $hasHotels   = !empty($booking->hotel_bookings);
                            $hasPackages = !empty($booking->package_bookings);

                            if ($hasPackages) {
                                $typeLabel = 'Package';
                                $typeBadge = 'type-package';
                            } elseif ($hasFlights && $hasHotels) {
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

                            // Build a short summary
                            $summaryParts = [];
                            foreach ($booking->package_bookings as $pb) {
                                if ($pb->hasValue('package')) {
                                    $summaryParts[] = '📦 ' . h($pb->package->name)
                                        . ' · ' . h($pb->number_of_passengers) . ' passenger' . ($pb->number_of_passengers !== 1 ? 's' : '');
                                }
                            }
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

                            $statusClasses = [
                                'pending'   => 'status-pending',
                                'reviewing' => 'status-reviewing',
                                'booked'    => 'status-handled',
                                'rejected'  => 'status-rejected',
                            ];
                            $statusClass = $statusClasses[$booking->status] ?? 'status-pending';
                        ?>
                        <tr>
                            <td style="color: #6b7280; white-space: nowrap;">#<?= h($booking->id) ?></td>
                            <td><span class="booking-type-badge <?= $typeBadge ?>"><?= $typeLabel ?></span></td>
                            <td style="max-width: 320px;">
                                <?php if ($summary): ?>
                                    <span style="font-size: 0.9rem;"><?= $summary ?></span>
                                <?php else: ?>
                                    <span style="color: #9ca3af; font-size: 0.9rem;">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status-badge <?= $statusClass ?>"><?= h(ucfirst($booking->status)) ?></span>
                            </td>
                            <td style="white-space: nowrap;"><?= h($booking->date ? $booking->date->format('d/m/Y') : '') ?></td>
                            <td style="text-align: right; white-space: nowrap;">
                                <?= $this->Html->link('View Details', ['action' => 'view', $booking->id], ['class' => 'btn-action btn-action-view']) ?>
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
.type-package  { background: #d1fae5; color: #065f46; }
.type-other    { background: #f3f4f6; color: #374151; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.querySelector('input[name="search"]');
        if (!input) return;
        input.addEventListener('input', function() {
            const q = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
        // Apply on load if value already set
        if (input.value) input.dispatchEvent(new Event('input'));
    });
</script>
