<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FlightBooking $flightBooking
 */
?>
<div class="container py-5">
    <?= $this->Html->link('← Back to Flight Bookings', ['action' => 'index'], ['class' => 'back-link']) ?>

    <?= $this->Flash->render() ?>

    <div class="card shadow-sm" style="margin-top: 1rem;">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1.5rem;">
                <div>
                    <h3 class="mb-2">Flight Booking from <strong><?= h(trim(($flightBooking->user->first_name ?? 'Unknown') . ' ' . ($flightBooking->user->last_name ?? '')) ?: $flightBooking->user->email) ?></strong></h3>
                    <p style="color: #6b7280; margin: 0;">ID: <?= h($flightBooking->id) ?></p>
                </div>
                <div style="text-align: right;">
                    <?php
                        $statusClasses = [
                            'pending' => 'status-pending',
                            'reviewing' => 'status-reviewing',
                            'booked' => 'status-handled',
                            'rejected' => 'status-rejected',
                        ];
                        $statusClass = $statusClasses[$flightBooking->status] ?? 'status-pending';
                    ?>
                    <span class="status-badge <?= $statusClass ?>" style="font-size: 1rem;"><?= h(ucfirst($flightBooking->status)) ?></span>
                </div>
            </div>

            <!-- Enquiry Information -->
            <div class="mb-4">
                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Email</div>
                        <div><?= $this->Html->link(h($flightBooking->user->email), 'mailto:' . $flightBooking->user->email) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Submitted</div>
                        <div><?= h($flightBooking->date) ?></div>
                    </div>
                </div>
            </div>

            <!-- Trip Details -->
            <div class="mb-4">
                <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Trip Details</h5>
                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="text-muted small">Trip Type</div>
                        <div><?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Number of Passengers</div>
                        <div><?= h($flightBooking->number_of_passengers) ?></div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">Cabin Type</div>
                        <div><?= h(ucfirst($flightBooking->cabin_type)) ?></div>
                    </div>
                </div>
            </div>

            <!-- Selected Flights (if available) -->
            <?php if (!empty($flightBooking->flight_booking_flights) && count($flightBooking->flight_booking_flights) > 0): ?>
                <div class="mb-4">
                    <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Selected Flights</h5>
                    <?php foreach ($flightBooking->flight_booking_flights as $flightData): ?>
                        <!-- Outbound Flight -->
                        <?php if (!empty($flightData->outbound_departure_airport)): ?>
                            <div class="bg-light rounded p-3 mb-3">
                                <h6 class="mb-2">Outbound Flight</h6>
                                <div class="row gy-2 small">
                                    <div class="col-md-4">
                                        <strong><?= h($flightData->outbound_departure_airport) ?></strong> → <strong><?= h($flightData->outbound_arrival_airport) ?></strong>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted">Departure</div>
                                        <div><?= h($flightData->outbound_departure_time) ?></div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted">Airline</div>
                                        <div><?= h($flightData->outbound_airline_name) ?></div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted">Price</div>
                                        <div><?= h(number_format($flightData->outbound_price ?? 0, 2)) ?> AUD</div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Return Flight -->
                        <?php if (!empty($flightData->return_departure_airport)): ?>
                            <div class="bg-light rounded p-3 mb-3">
                                <h6 class="mb-2">Return Flight</h6>
                                <div class="row gy-2 small">
                                    <div class="col-md-4">
                                        <strong><?= h($flightData->return_departure_airport) ?></strong> → <strong><?= h($flightData->return_arrival_airport) ?></strong>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted">Departure</div>
                                        <div><?= h($flightData->return_departure_time) ?></div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted">Airline</div>
                                        <div><?= h($flightData->return_airline_name) ?></div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="text-muted">Price</div>
                                        <div><?= h(number_format($flightData->return_price ?? 0, 2)) ?> AUD</div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Passengers -->
            <?php if (!empty($flightBooking->booking_passengers) && count($flightBooking->booking_passengers) > 0): ?>
                <div class="mb-4">
                    <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Passengers</h5>
                    <div class="row gy-3">
                        <?php foreach ($flightBooking->booking_passengers as $passengers): ?>
                            <div class="col-md-6">
                                <div class="border rounded p-3">
                                    <div class="mb-2">
                                        <strong><?= h(trim($passengers->first_name . ' ' . $passengers->last_name)) ?></strong>
                                    </div>
                                    <div class="small text-muted">
                                        <div><strong>Date of Birth:</strong> <?= h($passengers->date_of_birth) ?></div>
                                        <div><strong>Gender:</strong> <?= h(ucfirst(str_replace('prefer not to say', 'Prefer not to say', $passengers->gender))) ?></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Special Requests -->
            <?php if (!empty($flightBooking->special_requests)): ?>
                <div class="mb-4">
                    <h5 class="mb-3" style="border-bottom: 2px solid #e5e7eb; padding-bottom: 0.75rem;">Special Requests</h5>
                    <div class="bg-light rounded-3 p-4">
                        <p class="mb-0"><?= $this->Text->autoParagraph(h($flightBooking->special_requests)); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Actions -->
                <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
                    <?php if ($flightBooking->status !== 'reviewing'): ?>
                        <?= $this->Html->link('Mark as Reviewing', ['action' => 'updateStatus', $flightBooking->id, 'reviewing'], ['class' => 'btn-action btn-action-mark-reviewing']) ?>
                    <?php endif; ?>
                    <?php if ($flightBooking->status !== 'booked'): ?>
                        <?= $this->Html->link('Mark as Booked', ['action' => 'updateStatus', $flightBooking->id, 'booked'], ['class' => 'btn-action btn-action-mark-booked']) ?>
                    <?php endif; ?>
                    <?php if ($flightBooking->status !== 'rejected'): ?>
                        <?= $this->Html->link('Mark as Rejected', ['action' => 'updateStatus', $flightBooking->id, 'rejected'], ['class' => 'btn-action btn-action-mark-rejected']) ?>
                    <?php endif; ?>
                    <?php if ($flightBooking->status !== 'pending'): ?>
                        <?= $this->Html->link('Mark as Pending', ['action' => 'updateStatus', $flightBooking->id, 'pending'], ['class' => 'btn-action btn-action-mark-pending']) ?>
                    <?php endif; ?>
                    <?= $this->Form->postLink('Delete', ['action' => 'delete', $flightBooking->id], [
                        'confirm' => 'Are you sure you want to delete this flight booking?',
                        'class' => 'btn-action btn-action-danger',
                    ]) ?>
                </div>
        </div>
    </div>
</div>
