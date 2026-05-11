<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HotelBooking $hotelBooking
 */
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?= $this->Html->link('← Back to My Bookings', ['action' => 'my_bookings'], ['class' => 'back-link']) ?>

            <?= $this->Flash->render() ?>

            <div class="card shadow-sm" style="margin-top: 1rem;">
                <div class="card-body p-5">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 2rem;">
                        <div>
                            <h3 class="mb-2">Hotel Booking</h3>
                            <p style="color: #6b7280; margin: 0;">ID: #<?= h($hotelBooking->id) ?></p>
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

                    <!-- Hotel Information -->
                    <div class="mb-4">
                        <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Hotel Details</h5>
                        <div class="row gy-3">
                            <div class="col-md-6">
                                <div class="text-muted small">Hotel Name</div>
                                <div><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->name) : 'Not specified' ?></div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Location</div>
                                <div><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->city) : 'Not specified' ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div class="mb-4">
                        <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Stay Dates</h5>
                        <div class="row gy-3">
                            <div class="col-md-4">
                                <div class="text-muted small">Check-in</div>
                                <div><?= h($hotelBooking->check_in_date) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Check-out</div>
                                <div><?= h($hotelBooking->check_out_date) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Room Type</div>
                                <div><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing -->
                    <div class="mb-4">
                        <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Price</h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-muted small">Total Price</div>
                                <div style="font-size: 1.25rem; font-weight: bold;"><?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</div>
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

                    <!-- Timestamps -->
                    <div class="mb-4 small text-muted">
                        <p style="margin-bottom: 0.25rem;"><strong>Submitted:</strong> <?= h($hotelBooking->created ? $hotelBooking->created->format('l jS F Y \a\t H:i') : 'Unknown') ?></p>
                        <p style="margin: 0;"><strong>Last Updated:</strong> <?= h($hotelBooking->modified ? $hotelBooking->modified->format('l jS F Y \a\t H:i') : 'Unknown') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>