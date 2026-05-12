<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $hotels
 */

$isAdmin = $this->request->getAttribute('identity')?->roles === 'admin';
?>
<div class="admin-table-page">
    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Bookings', ['action' => 'index'], ['class' => 'back-link']) ?>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Manage Booking #<?= h($booking->id) ?></h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">
                    Submitted <?= h($booking->date ? $booking->date->format('l jS F Y \a\t H:i') : '') ?>
                </p>
            </div>
            <div>
                <?php
                    $statusClasses = [
                        'pending'   => 'status-pending',
                        'reviewing' => 'status-reviewing',
                        'booked'    => 'status-handled',
                        'rejected'  => 'status-rejected',
                    ];
                    $statusClass = $statusClasses[$booking->status] ?? 'status-pending';
                ?>
                <span class="status-badge <?= $statusClass ?>" style="font-size: 1rem;"><?= h(ucfirst($booking->status)) ?></span>
            </div>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <?= $this->Form->create($booking, ['id' => 'bookingManageForm']) ?>

    <!-- ── Lead Traveller ────────────────────────────────────────────────── -->
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
            <h2 style="margin: 0; font-size: 1.1rem; color: #374151; text-transform: uppercase; letter-spacing: 0.05em;">Lead Traveller</h2>
            <button type="button" class="edit-toggle-btn" data-section="lead-traveller" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 0.875rem; text-decoration: underline;">Edit</button>
        </div>
        
        <div id="lead-traveller-view" class="section-view">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <div class="text-muted small">Name</div>
                    <div><?= h(trim($booking->first_name . ' ' . $booking->last_name)) ?></div>
                </div>
                <div>
                    <div class="text-muted small">Email</div>
                    <div><?= $this->Html->link(h($booking->email), 'mailto:' . $booking->email) ?></div>
                </div>
                <div>
                    <div class="text-muted small">Phone</div>
                    <div><?= h($booking->phone ?: '—') ?></div>
                </div>
                <div>
                    <div class="text-muted small">Status</div>
                    <div><?= h(ucfirst($booking->status)) ?></div>
                </div>
            </div>
        </div>

        <div id="lead-traveller-edit" class="section-edit" style="display: none;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control']) ?>
                <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control']) ?>
                <?= $this->Form->control('email', ['label' => 'Email', 'type' => 'email', 'class' => 'form-control']) ?>
                <?= $this->Form->control('phone', ['label' => 'Phone', 'class' => 'form-control']) ?>
                <?= $this->Form->control('status', ['label' => 'Status', 'options' => ['pending' => 'Pending', 'reviewing' => 'Reviewing', 'booked' => 'Booked', 'rejected' => 'Rejected'], 'class' => 'form-control']) ?>
            </div>
            <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                <button type="button" class="edit-cancel-btn" data-section="lead-traveller" class="btn btn-secondary btn-sm" style="background: none; border: 1px solid #d1d5db; color: #374151; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>

    <!-- ── Flight Bookings ────────────────────────────────────────────────── -->
    <?php foreach ($booking->flight_bookings as $fbIdx => $flightBooking): ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 0.75rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <span style="font-size: 1.4rem;">✈️</span>
                    <h2 style="margin: 0; font-size: 1.15rem; color: #0B1F3B;">
                        Flight Booking
                        <span style="font-size: 0.85rem; font-weight: 400; color: #6b7280; margin-left: 0.5rem;">
                            <?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?>
                            &nbsp;·&nbsp; <?= h($flightBooking->number_of_passengers) ?> passenger<?= $flightBooking->number_of_passengers !== 1 ? 's' : '' ?>
                            &nbsp;·&nbsp; <?= h(ucfirst($flightBooking->cabin_type)) ?>
                        </span>
                    </h2>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: center;">
                    <button type="button" class="edit-toggle-btn" data-section="flight-<?= $fbIdx ?>" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 0.875rem; text-decoration: underline;">Edit</button>
                </div>
        </div>

        <div id="flight-<?= $fbIdx ?>-view" class="section-view">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                <div>
                    <div class="text-muted small">Trip Type</div>
                    <div><?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?></div>
                </div>
                <div>
                    <div class="text-muted small">Cabin Type</div>
                    <div><?= h(ucfirst($flightBooking->cabin_type)) ?></div>
                </div>
                <div>
                    <div class="text-muted small">Passengers</div>
                    <div><?= h($flightBooking->number_of_passengers) ?> passenger<?= $flightBooking->number_of_passengers !== 1 ? 's' : '' ?></div>
                </div>
            </div>

            <?php if (!empty($flightBooking->flight_booking_flights)): ?>
                <div style="margin-bottom: 1rem;">
                    <h3 style="margin: 0 0 0.75rem; font-size: 1rem; color: #374151;">Selected Flights</h3>
                    <?php foreach ($flightBooking->flight_booking_flights as $flightData): ?>
                        <?php if (!empty($flightData->outbound_departure_airport)): ?>
                        <div class="flight-booking-type">Outbound Flight</div>
                        <div class="flight-booking-card">
                            <div class="flight-booking-card__airline">
                                <div class="flight-booking-card__airline-name"><?= h($flightData->outbound_airline_name) ?></div>
                            </div>
                            <div class="flight-booking-card__route">
                                <div class="flight-booking-card__endpoint">
                                    <div class="flight-booking-card__time"><?= h(date('H:i', strtotime($flightData->outbound_departure_time))) ?></div>
                                    <div class="flight-booking-card__code"><?= h($flightData->outbound_departure_airport) ?></div>
                                </div>
                                <div class="flight-booking-card__timeline">
                                    <div class="flight-booking-card__line">
                                        <div class="flight-booking-card__dot"></div>
                                        <div class="flight-booking-card__dot"></div>
                                    </div>
                                    <div class="flight-booking-card__stops">Direct</div>
                                </div>
                                <div class="flight-booking-card__endpoint flight-booking-card__endpoint--right">
                                    <div class="flight-booking-card__time"><?= h(date('H:i', strtotime($flightData->outbound_arrival_time ?? $flightData->outbound_departure_time))) ?></div>
                                    <div class="flight-booking-card__code"><?= h($flightData->outbound_arrival_airport) ?></div>
                                </div>
                            </div>
                            <div class="flight-booking-card__price">
                                <div class="flight-booking-card__price-amount">$<?= h(number_format($flightData->outbound_price ?? 0, 2)) ?></div>
                                <div class="flight-booking-card__price-label">per person</div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($flightData->return_departure_airport)): ?>
                        <div class="flight-booking-type">Return Flight</div>
                        <div class="flight-booking-card">
                            <div class="flight-booking-card__airline">
                                <div class="flight-booking-card__airline-name"><?= h($flightData->return_airline_name) ?></div>
                            </div>
                            <div class="flight-booking-card__route">
                                <div class="flight-booking-card__endpoint">
                                    <div class="flight-booking-card__time"><?= h(date('H:i', strtotime($flightData->return_departure_time))) ?></div>
                                    <div class="flight-booking-card__code"><?= h($flightData->return_departure_airport) ?></div>
                                </div>
                                <div class="flight-booking-card__timeline">
                                    <div class="flight-booking-card__line">
                                        <div class="flight-booking-card__dot"></div>
                                        <div class="flight-booking-card__dot"></div>
                                    </div>
                                    <div class="flight-booking-card__stops">Direct</div>
                                </div>
                                <div class="flight-booking-card__endpoint flight-booking-card__endpoint--right">
                                    <div class="flight-booking-card__time"><?= h(date('H:i', strtotime($flightData->return_arrival_time ?? $flightData->return_departure_time))) ?></div>
                                    <div class="flight-booking-card__code"><?= h($flightData->return_arrival_airport) ?></div>
                                </div>
                            </div>
                            <div class="flight-booking-card__price">
                                <div class="flight-booking-card__price-amount">$<?= h(number_format($flightData->return_price ?? 0, 2)) ?></div>
                                <div class="flight-booking-card__price-label">per person</div>
                            </div>
                        </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p style="color: #6b7280; margin: 0 0 1rem;">No flight legs are available to display.</p>
            <?php endif; ?>

            <?php if ($fbIdx === 0 && !empty($booking->booking_passengers)): ?>
                <div style="margin-bottom: 1rem;">
                    <h3 style="margin: 0 0 0.75rem; font-size: 1rem; color: #374151;">Passengers</h3>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
                        <?php foreach ($booking->booking_passengers as $pIdx => $passenger): ?>
                            <div style="border: 1px solid var(--color-border-light); border-radius: 8px; padding: 1rem;">
                                <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 0.75rem;">
                                    <div>
                                        <div style="font-weight: 700; margin-bottom: 0.4rem;">
                                            <?= h(trim($passenger->first_name . ' ' . $passenger->last_name)) ?>
                                            <span style="font-weight: 400; color: #9ca3af; font-size: 0.8rem; margin-left: 0.4rem;">Passenger <?= $pIdx + 1 ?></span>
                                        </div>
                                    </div>
                                    <button type="button" class="edit-toggle-btn" data-section="flight-<?= $fbIdx ?>-passenger-<?= $pIdx ?>" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 0.875rem; text-decoration: underline;">Edit</button>
                                </div>

                                <div id="flight-<?= $fbIdx ?>-passenger-<?= $pIdx ?>-view" class="section-view">
                                    <div style="color: #6b7280; font-size: 0.875rem;">
                                        <div><strong>Date of Birth:</strong> <?= h($passenger->date_of_birth) ?></div>
                                        <div><strong>Gender:</strong> <?= h(ucfirst(str_replace('prefer not to say', 'Prefer not to say', $passenger->gender))) ?></div>
                                    </div>
                                </div>

                                <div id="flight-<?= $fbIdx ?>-passenger-<?= $pIdx ?>-edit" class="section-edit" style="display: none; margin-top: 1rem;">
                                    <?= $this->Form->control("booking_passengers.{$pIdx}.id", ['type' => 'hidden']) ?>
                                    <?= $this->Form->control("booking_passengers.{$pIdx}.booking_id", ['type' => 'hidden']) ?>
                                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
                                        <?= $this->Form->control("booking_passengers.{$pIdx}.first_name", ['label' => 'First Name', 'class' => 'form-control']) ?>
                                        <?= $this->Form->control("booking_passengers.{$pIdx}.last_name", ['label' => 'Last Name', 'class' => 'form-control']) ?>
                                        <?= $this->Form->control("booking_passengers.{$pIdx}.date_of_birth", ['label' => 'Date of Birth', 'type' => 'date', 'class' => 'form-control']) ?>
                                        <?= $this->Form->control("booking_passengers.{$pIdx}.gender", ['label' => 'Gender', 'type' => 'select', 'options' => ['male' => 'Male', 'female' => 'Female', 'prefer not to say' => 'Prefer not to say'], 'empty' => 'Select gender', 'class' => 'form-control']) ?>
                                    </div>
                                    <div style="display: flex; gap: 0.75rem; margin-top: 1rem; align-items: center; flex-wrap: wrap;">
                                        <button type="submit" class="btn btn-primary btn-sm">Save Passenger</button>
                                        <button type="button" class="edit-cancel-btn" data-section="flight-<?= $fbIdx ?>-passenger-<?= $pIdx ?>" style="background: none; border: 1px solid #d1d5db; color: #374151; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($booking->special_requests)): ?>
                <div>
                    <h3 style="margin: 0 0 0.75rem; font-size: 1rem; color: #374151;">Special Requests</h3>
                    <div style="background: var(--color-surface-alt); border-radius: 8px; padding: 1.25rem;">
                        <?= $this->Text->autoParagraph(h($booking->special_requests)) ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div id="flight-<?= $fbIdx ?>-edit" class="section-edit" style="display: none;">
            <?= $this->Form->control("flight_bookings.{$fbIdx}.id", ['type' => 'hidden']) ?>
            <?= $this->Form->control("flight_bookings.{$fbIdx}.booking_id", ['type' => 'hidden']) ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <?= $this->Form->control("flight_bookings.{$fbIdx}.trip_type", ['label' => 'Trip Type', 'options' => ['one-way' => 'One Way', 'return' => 'Return'], 'class' => 'form-control']) ?>
                <?= $this->Form->control("flight_bookings.{$fbIdx}.cabin_type", ['label' => 'Cabin Type', 'options' => ['economy' => 'Economy', 'premium-economy' => 'Premium Economy', 'business' => 'Business', 'first' => 'First'], 'class' => 'form-control']) ?>
                <?= $this->Form->control("flight_bookings.{$fbIdx}.number_of_passengers", ['label' => 'Number of Passengers', 'type' => 'number', 'min' => 1, 'class' => 'form-control']) ?>
            </div>

            <div style="display: flex; gap: 0.75rem; margin-top: 1rem; align-items: center; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                <button type="submit" formmethod="post" formaction="<?= $this->Url->build(['action' => 'removeFlightBooking', $flightBooking->id]) ?>" onclick="return confirm('Remove this flight from the booking? If it is the final item on the booking, the entire booking will be deleted.')" style="background: none; border: 1px solid #d1d5db; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Remove from Booking</button>
                <button type="button" class="edit-cancel-btn" data-section="flight-<?= $fbIdx ?>" style="background: none; border: 1px solid #d1d5db; color: #374151; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- ── Hotel Bookings ────────────────────────────────────────────────── -->
    <?php foreach ($booking->hotel_bookings as $hbIdx => $hotelBooking): ?>
    <?php
        $checkIn  = $hotelBooking->check_in_date  ?? null;
        $checkOut = $hotelBooking->check_out_date ?? null;
        $nights   = ($checkIn && $checkOut) ? $checkOut->diff($checkIn)->days : null;
    ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem; gap: 0.75rem; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <span style="font-size: 1.4rem;">🏨</span>
                    <h2 style="margin: 0; font-size: 1.15rem; color: #0B1F3B;">
                        Hotel Booking
                        <?php if ($hotelBooking->hasValue('hotel')): ?>
                        <span style="font-size: 0.85rem; font-weight: 400; color: #6b7280; margin-left: 0.5rem;">
                            <?= h($hotelBooking->hotel->name) ?>
                            <?php if ($nights !== null): ?>
                                &nbsp;·&nbsp; <?= $nights ?> night<?= $nights !== 1 ? 's' : '' ?>
                            <?php endif; ?>
                        </span>
                        <?php endif; ?>
                    </h2>
                </div>
                <div style="display: flex; gap: 0.75rem; align-items: center;">
                    <button type="button" class="edit-toggle-btn" data-section="hotel-<?= $hbIdx ?>" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 0.875rem; text-decoration: underline;">Edit</button>
                </div>
        </div>

        <div id="hotel-<?= $hbIdx ?>-view" class="section-view">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
                <?php if ($hotelBooking->hasValue('hotel')): ?>
                <div>
                    <div class="text-muted small">Hotel</div>
                    <div><?= h($hotelBooking->hotel->name) ?></div>
                    <div style="color: #6b7280; font-size: 0.875rem;"><?= h($hotelBooking->hotel->city) ?></div>
                </div>
                <?php endif; ?>
                <div>
                    <div class="text-muted small">Check-in</div>
                    <div><?= $checkIn ? h($checkIn->format('d M Y')) : '—' ?></div>
                </div>
                <div>
                    <div class="text-muted small">Check-out</div>
                    <div><?= $checkOut ? h($checkOut->format('d M Y')) : '—' ?></div>
                </div>
                <div>
                    <div class="text-muted small">Room Type</div>
                    <div><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></div>
                </div>
                <div>
                    <div class="text-muted small">Total Price</div>
                    <div style="font-weight: 700; color: #059669;">$<?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</div>
                </div>
            </div>
        </div>

        <div id="hotel-<?= $hbIdx ?>-edit" class="section-edit" style="display: none;">
            <?= $this->Form->control("hotel_bookings.{$hbIdx}.id", ['type' => 'hidden']) ?>
            <?= $this->Form->control("hotel_bookings.{$hbIdx}.booking_id", ['type' => 'hidden']) ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <?= $this->Form->control("hotel_bookings.{$hbIdx}.hotel_id", ['label' => 'Hotel', 'options' => $hotels, 'class' => 'form-control', 'required' => true]) ?>
                <?= $this->Form->control("hotel_bookings.{$hbIdx}.check_in_date", ['label' => 'Check-in Date', 'type' => 'date', 'class' => 'form-control', 'required' => true]) ?>
                <?= $this->Form->control("hotel_bookings.{$hbIdx}.check_out_date", ['label' => 'Check-out Date', 'type' => 'date', 'class' => 'form-control', 'required' => true]) ?>
                <?= $this->Form->control("hotel_bookings.{$hbIdx}.room_type", ['label' => 'Room Type', 'class' => 'form-control']) ?>
                <?= $this->Form->control("hotel_bookings.{$hbIdx}.price", ['label' => 'Price (AUD)', 'type' => 'number', 'step' => 0.01, 'class' => 'form-control', 'required' => true]) ?>
            </div>
            <div style="display: flex; gap: 0.75rem; margin-top: 1rem; align-items: center; flex-wrap: wrap;">
                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                <button type="submit" formmethod="post" formaction="<?= $this->Url->build(['action' => 'removeHotelBooking', $hotelBooking->id]) ?>" onclick="return confirm('Remove this hotel from the booking? If it is the final item on the booking, the entire booking will be deleted.')" style="background: none; border: 1px solid #d1d5db; color: #dc2626; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Remove from Booking</button>
                <button type="button" class="edit-cancel-btn" data-section="hotel-<?= $hbIdx ?>" style="background: none; border: 1px solid #d1d5db; color: #374151; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- ── Special Requests ────────────────────────────────────────────────────– -->
    <?php if (!empty($booking->special_requests)): ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
            <h2 style="margin: 0; font-size: 1.1rem; color: #374151; text-transform: uppercase; letter-spacing: 0.05em;">Special Requests</h2>
            <button type="button" class="edit-toggle-btn" data-section="special-requests" style="background: none; border: none; color: #3b82f6; cursor: pointer; font-size: 0.875rem; text-decoration: underline;">Edit</button>
        </div>

        <div id="special-requests-view" class="section-view">
            <div style="background: var(--color-surface-alt); border-radius: 8px; padding: 1.25rem;">
                <?= $this->Text->autoParagraph(h($booking->special_requests)) ?>
            </div>
        </div>

        <div id="special-requests-edit" class="section-edit" style="display: none;">
            <?= $this->Form->control('special_requests', ['label' => 'Special Requests', 'type' => 'textarea', 'rows' => 5, 'class' => 'form-control']) ?>
            <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
                <button type="submit" class="btn btn-primary btn-sm">Save Changes</button>
                <button type="button" class="edit-cancel-btn" data-section="special-requests" style="background: none; border: 1px solid #d1d5db; color: #374151; padding: 0.375rem 0.75rem; border-radius: 4px; cursor: pointer;">Cancel</button>
            </div>
        </div>
    </div>
    <?php endif; ?>


    <!-- ── Status & Actions ───────────────────────────────────────────────– -->
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <h2 style="margin-top: 0; font-size: 1.1rem; color: #374151; text-transform: uppercase; letter-spacing: 0.05em;">Actions</h2>
        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            <?php if ($booking->status !== 'reviewing'): ?>
                <?= $this->Html->link('Mark as Reviewing', ['action' => 'updateStatus', $booking->id, 'reviewing'], ['class' => 'btn-action btn-action-mark-reviewing']) ?>
            <?php endif; ?>
            <?php if ($booking->status !== 'booked'): ?>
                <?= $this->Html->link('Mark as Booked', ['action' => 'updateStatus', $booking->id, 'booked'], ['class' => 'btn-action btn-action-mark-booked']) ?>
            <?php endif; ?>
            <?php if ($booking->status !== 'rejected'): ?>
                <?= $this->Html->link('Mark as Rejected', ['action' => 'updateStatus', $booking->id, 'rejected'], ['class' => 'btn-action btn-action-mark-rejected']) ?>
            <?php endif; ?>
            <?php if ($booking->status !== 'pending'): ?>
                <?= $this->Html->link('Mark as Pending', ['action' => 'updateStatus', $booking->id, 'pending'], ['class' => 'btn-action btn-action-mark-pending']) ?>
            <?php endif; ?>
            <?= $this->Form->postLink('Delete Booking', ['action' => 'delete', $booking->id], [
                'confirm' => 'Are you sure you want to delete this booking? This will also delete all associated child bookings.',
                'class' => 'btn-action btn-action-danger',
            ]) ?>
        </div>
    </div>

    <?= $this->Form->end() ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.edit-toggle-btn');
    const cancelButtons = document.querySelectorAll('.edit-cancel-btn');

    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            const viewEl = document.getElementById(section + '-view');
            const editEl = document.getElementById(section + '-edit');
            
            if (viewEl) viewEl.style.display = 'none';
            if (editEl) editEl.style.display = 'block';
            this.style.display = 'none';
        });
    });

    cancelButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const section = this.getAttribute('data-section');
            const viewEl = document.getElementById(section + '-view');
            const editEl = document.getElementById(section + '-edit');
            const toggleBtn = document.querySelector('.edit-toggle-btn[data-section="' + section + '"]');
            
            if (viewEl) viewEl.style.display = 'block';
            if (editEl) editEl.style.display = 'none';
            if (toggleBtn) toggleBtn.style.display = 'inline-block';
        });
    });
});
</script>
