<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking
 */

$isAdmin = $this->request->getAttribute('identity')?->roles === 'admin';
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?php if ($isAdmin): ?>
            <?= $this->Html->link('← Back to All Bookings', ['action' => 'index'], ['class' => 'back-link']) ?>
        <?php else: ?>
            <?= $this->Html->link('← Back to My Bookings', ['action' => 'myBookings'], ['class' => 'back-link']) ?>
        <?php endif; ?>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Booking #<?= h($booking->id) ?></h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">
                    Submitted <?= h($booking->date ? $booking->date->format('l jS F Y \a\t H:i') : '') ?>
                </p>
            </div>
            <div>
                <?php
                    $statusClasses = [
                        'paid'   => 'status-handled',
                        'unpaid' => 'status-pending',
                    ];
                    $statusClass = $statusClasses[$booking->status] ?? 'status-pending';
                ?>
                <span class="status-badge <?= $statusClass ?>" style="font-size: 1rem;"><?= h(ucfirst($booking->status)) ?></span>
            </div>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <!--  Lead Traveller ─ -->
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <h2 style="margin-top: 0; font-size: 1.1rem; color: #374151; text-transform: uppercase; letter-spacing: 0.05em;">Lead Traveller</h2>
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
        </div>
    </div>

    <!--  Flight Bookings  -->
    <?php foreach ($booking->flight_bookings as $flightBooking): ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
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
            <div>
                <?= $this->Html->link('Rebook', ['controller' => 'Flights', 'action' => 'rebook', $booking->id], ['class' => 'btn btn-secondary']) ?>
            </div>
        </div>

        <div style="border: 1px solid #e5e7eb; border-radius: 8px; padding: 1rem; margin-bottom: 1rem;">
            <h3 style="margin: 0 0 1rem; font-size: 1rem; color: #374151;">Selected Flights</h3>
            <div>
                <?php if (!empty($flightBooking->flight_booking_flights)): ?>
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
                <?php else: ?>
                    <p style="color: #6b7280; margin: 0;">No flight legs are available to display.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!--  Hotel Bookings ─ -->
    <?php foreach ($booking->hotel_bookings as $hotelBooking): ?>
    <?php
        $checkIn  = $hotelBooking->check_in_date  ?? null;
        $checkOut = $hotelBooking->check_out_date ?? null;
        $nights   = ($checkIn && $checkOut) ? $checkOut->diff($checkIn)->days : null;
    ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem;">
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
            <div>
                <?= $this->Html->link('Rebook', ['controller' => 'Hotels', 'action' => 'rebook', $booking->id], ['class' => 'btn btn-secondary']) ?>
            </div>
        </div>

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
    <?php endforeach; ?>

    <!--  Package Bookings ─ -->
    <?php foreach ($booking->package_bookings as $packageBooking): ?>
    <?php
        $pkgCheckIn  = $packageBooking->check_in_date  ?? null;
        $pkgCheckOut = $packageBooking->check_out_date ?? null;
        $pkgNights   = ($pkgCheckIn && $pkgCheckOut) ? $pkgCheckOut->diff($pkgCheckIn)->days : null;
        $pkg         = $packageBooking->hasValue('package') ? $packageBooking->package : null;
    ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.25rem;">
            <span style="font-size: 1.4rem;">📦</span>
            <h2 style="margin: 0; font-size: 1.15rem; color: #0B1F3B;">
                Package Booking
                <?php if ($pkg): ?>
                <span style="font-size: 0.85rem; font-weight: 400; color: #6b7280; margin-left: 0.5rem;">
                    <?= h($pkg->name) ?>
                    &nbsp;·&nbsp; <?= h($packageBooking->number_of_passengers) ?> passenger<?= $packageBooking->number_of_passengers !== 1 ? 's' : '' ?>
                </span>
                <?php endif; ?>
            </h2>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem;">
            <?php if ($pkg): ?>
            <div>
                <div class="text-muted small">Package</div>
                <div style="font-weight: 600;"><?= h($pkg->name) ?></div>
                <?php if ($pkg->description): ?>
                    <div style="color: #6b7280; font-size: 0.875rem;"><?= h($pkg->description) ?></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <div>
                <div class="text-muted small">Check-in</div>
                <div><?= $pkgCheckIn ? h($pkgCheckIn->format('d M Y')) : '—' ?></div>
            </div>
            <div>
                <div class="text-muted small">Check-out</div>
                <div><?= $pkgCheckOut ? h($pkgCheckOut->format('d M Y')) : '—' ?></div>
            </div>
            <?php if ($pkgNights !== null): ?>
            <div>
                <div class="text-muted small">Duration</div>
                <div><?= $pkgNights ?> night<?= $pkgNights !== 1 ? 's' : '' ?></div>
            </div>
            <?php endif; ?>
            <div>
                <div class="text-muted small">Passengers</div>
                <div><?= h($packageBooking->number_of_passengers) ?></div>
            </div>
            <div>
                <div class="text-muted small">Package Price</div>
                <div style="font-weight: 700; color: #059669;">$<?= number_format((float)$packageBooking->price, 2) ?> AUD</div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

    <!--  Passengers ─ -->
    <?php if (!empty($booking->booking_passengers)): ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <h2 style="margin-top: 0; font-size: 1.1rem; color: #374151; text-transform: uppercase; letter-spacing: 0.05em;">Passengers</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1rem;">
            <?php foreach ($booking->booking_passengers as $i => $passenger): ?>
                <div style="border: 1px solid var(--color-border-light); border-radius: 8px; padding: 1rem;">
                    <div style="font-weight: 700; margin-bottom: 0.4rem;">
                        <?= h(trim($passenger->first_name . ' ' . $passenger->last_name)) ?>
                        <span style="font-weight: 400; color: #9ca3af; font-size: 0.8rem; margin-left: 0.4rem;">Passenger <?= $i + 1 ?></span>
                    </div>
                    <div style="color: var(--color-muted); font-size: 0.875rem;">
                        <div><strong>Date of Birth:</strong> <?= h($passenger->date_of_birth) ?></div>
                        <div><strong>Gender:</strong> <?= h(ucfirst(str_replace('prefer not to say', 'Prefer not to say', $passenger->gender))) ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!--  Special Requests ─ -->
    <?php if (!empty($booking->special_requests)): ?>
    <div class="admin-card" style="margin-bottom: 1.5rem;">
        <h2 style="margin-top: 0; font-size: 1.1rem; color: #374151; text-transform: uppercase; letter-spacing: 0.05em;">Special Requests</h2>
        <div style="background: var(--color-surface-alt); border-radius: 8px; padding: 1.25rem;">
            <?= $this->Text->autoParagraph(h($booking->special_requests)) ?>
        </div>
    </div>
    <?php endif; ?>

</div>
