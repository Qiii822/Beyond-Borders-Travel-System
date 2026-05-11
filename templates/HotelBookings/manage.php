<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HotelBooking $hotelBooking
 */
?>
<div class="container py-5">
    <?= $this->Html->link('← Back to Hotel Bookings', ['action' => 'index'], ['class' => 'back-link']) ?>

    <?= $this->Flash->render() ?>

    <div class="card shadow-sm" style="margin-top: 1rem;">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
                <div>
                    <h3 class="mb-2">Hotel Booking from <strong><?= h(trim(($hotelBooking->user->first_name ?? 'Unknown') . ' ' . ($hotelBooking->user->last_name ?? '')) ?: $hotelBooking->user->email) ?></strong></h3>
                    <p style="color: #6b7280; margin: 0;">ID: <?= h($hotelBooking->id) ?></p>
                </div>
                <div style="text-align: right;">
                    <?php
                        $statusClasses = [
                            'pending' => 'status-pending',
                            'reviewing' => 'status-reviewing',
                            'booked' => 'status-handled',
                            'rejected' => 'status-rejected',
                        ];
                        $statusClass = $statusClasses[$hotelBooking->status] ?? 'status-pending';
                    ?>
                    <span class="status-badge <?= $statusClass ?>" style="font-size: 1rem;"><?= h(ucfirst($hotelBooking->status)) ?></span>
                </div>
            </div>

            <!-- Booking Information -->
            <div class="mb-4">
                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Email</div>
                        <div><?= $this->Html->link(h($hotelBooking->user->email), 'mailto:' . $hotelBooking->user->email) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Submitted</div>
                        <div><?= h($hotelBooking->created ? $hotelBooking->created->format('l jS F Y \a\t H:i') : 'Unknown') ?></div>
                    </div>
                </div>
            </div>

            <!-- Hotel Details -->
            <div class="mb-4">
                <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Hotel Details</h5>
                <div class="row gy-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Hotel</div>
                        <div><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->name) : 'N/A' ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">City</div>
                        <div><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->city) : 'N/A' ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Check-in Date</div>
                        <div><?= h($hotelBooking->check_in_date) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Check-out Date</div>
                        <div><?= h($hotelBooking->check_out_date) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Room Type</div>
                        <div><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></div>
                    </div>
                </div>
            </div>

            <!-- Booking Summary -->
            <div class="mb-4">
                <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Booking Summary</h5>
                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Total Price</div>
                        <div><strong><?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</strong></div>
                    </div>
                </div>
            </div>

            <!-- Special Requests -->
            <?php if (!empty($hotelBooking->special_requests)): ?>
                <div class="mb-4">
                    <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Special Requests</h5>
                    <div class="bg-light rounded-3 p-4">
                        <p class="mb-0"><?= $this->Text->autoParagraph(h($hotelBooking->special_requests)); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Actions -->
            <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
                <?php if ($hotelBooking->status !== 'reviewing'): ?>
                    <?= $this->Html->link('Mark as Reviewing', ['action' => 'updateStatus', $hotelBooking->id, 'reviewing'], ['class' => 'btn-action btn-action-mark-reviewing']) ?>
                <?php endif; ?>
                <?php if ($hotelBooking->status !== 'booked'): ?>
                    <?= $this->Html->link('Mark as Booked', ['action' => 'updateStatus', $hotelBooking->id, 'booked'], ['class' => 'btn-action btn-action-mark-booked']) ?>
                <?php endif; ?>
                <?php if ($hotelBooking->status !== 'rejected'): ?>
                    <?= $this->Html->link('Mark as Rejected', ['action' => 'updateStatus', $hotelBooking->id, 'rejected'], ['class' => 'btn-action btn-action-mark-rejected']) ?>
                <?php endif; ?>
                <?php if ($hotelBooking->status !== 'pending'): ?>
                    <?= $this->Html->link('Mark as Pending', ['action' => 'updateStatus', $hotelBooking->id, 'pending'], ['class' => 'btn-action btn-action-mark-pending']) ?>
                <?php endif; ?>
                <?= $this->Form->postLink('Delete', ['action' => 'delete', $hotelBooking->id], [
                    'confirm' => 'Are you sure you want to delete this hotel booking?',
                    'class' => 'btn-action btn-action-danger',
                ]) ?>
            </div>
        </div>
    </div>
</div>
