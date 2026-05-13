<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking
 */
?>
<section class="booking-confirmation py-4">
    <div class="admin-table-page">

        <!-- Success header -->
        <div style="text-align: center; margin-bottom: 2rem;">
            <div style="display: inline-flex; align-items: center; justify-content: center; width: 64px; height: 64px; border-radius: 50%; background: var(--color-handled-bg); margin-bottom: 1rem;">
                <i class="fas fa-check-circle" style="font-size: 2rem; color: var(--color-green);"></i>
            </div>
            <h1 style="margin: 0 0 0.5rem; color: #0B1F3B;">Booking Received!</h1>
            <p style="color: #6b7280; margin: 0; font-size: 1.05rem;">
                Thank you for your booking. We have received your request and our team will be in touch shortly.
            </p>
        </div>

        <!-- Booking Details -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Booking Details</h5>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem 2rem;">
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Booking ID</div>
                    <div style="font-weight: 600; color: var(--color-navy);">#<?= h($booking->id) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Submitted By</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h(trim(($booking->first_name ?? 'Unknown') . ' ' . ($booking->last_name ?? ''))) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Status</div>
                    <div>
                        <span class="status-badge status-pending"><?= h(ucfirst($booking->status)) ?></span>
                    </div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Email</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($booking->email ?? '') ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Date Submitted</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($booking->created ? $booking->created->format('d/m/Y \a\t H:i') : ($booking->date ?? 'Just now')) ?></div>
                </div>
                <?php if (!empty($booking->booking_passengers)): ?>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Passengers</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h(count($booking->booking_passengers)) ?></div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Flight Booking(s) -->
        <?php if (!empty($booking->flight_bookings)): ?>
            <?php foreach ($booking->flight_bookings as $flightBooking): ?>
            <div class="admin-table-card" style="margin-bottom: 1.5rem;">
                <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                    <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">✈ Flight Booking</h5>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem; margin-bottom: 1.25rem;">
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Trip Type</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Cabin</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h(ucfirst($flightBooking->cabin_type ?? '—')) ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Passengers</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h($flightBooking->number_of_passengers) ?></div>
                    </div>
                </div>

                <?php if (!empty($flightBooking->flight_booking_flights)): ?>
                    <?php foreach ($flightBooking->flight_booking_flights as $flightData): ?>

                        <?php if (!empty($flightData->outbound_departure_airport)): ?>
                        <div style="font-size: 0.8rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Outbound Flight</div>
                        <div class="flight-booking-card" style="margin-bottom: 1rem;">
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
                        <div style="font-size: 0.8rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">Return Flight</div>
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
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Hotel Booking -->
        <?php if (!empty($booking->hotel_bookings)): ?>
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">🏨 Hotel Booking</h5>
            </div>
            <?php foreach ($booking->hotel_bookings as $hotelBooking): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem;">
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Hotel</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->name) : 'Not specified' ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Check-in</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($hotelBooking->check_in_date) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Check-out</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($hotelBooking->check_out_date) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Room Type</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Total Price</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Package Booking(s) -->
        <?php if (!empty($booking->booking_packages)): ?>
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">📦 Package Booking</h5>
            </div>
            <?php foreach ($booking->booking_packages as $pkgBooking): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.75rem;">
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Package</div>
                    <div style="font-weight: 600; color: var(--color-navy);">
                        <?= $pkgBooking->hasValue('package') ? h($pkgBooking->package->name) : 'Package #' . h($pkgBooking->package_id) ?>
                    </div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Check-in</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($pkgBooking->check_in_date) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Check-out</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($pkgBooking->check_out_date) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Passengers</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= h($pkgBooking->number_of_passengers) ?></div>
                </div>
                <div>
                    <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Total Price</div>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= number_format((float)$pkgBooking->price, 2) ?> AUD</div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Special Requests -->
        <?php if (!empty($booking->special_requests)): ?>
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Special Requests</h5>
            </div>
            <div style="color: var(--color-text); font-size: 0.95rem;">
                <?= $this->Text->autoParagraph(h($booking->special_requests)) ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- What happens next -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">What happens next?</h5>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; text-align: center;">
                <div>
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: var(--color-navy-light); color: var(--color-navy-mid); font-weight: 700; font-size: 1rem; margin-bottom: 0.75rem;">1</div>
                    <div style="font-weight: 600; color: var(--color-navy); margin-bottom: 0.35rem;">Review</div>
                    <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0;">Our team will review your booking within 24–48 hours</p>
                </div>
                <div>
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: var(--color-navy-light); color: var(--color-navy-mid); font-weight: 700; font-size: 1rem; margin-bottom: 0.75rem;">2</div>
                    <div style="font-weight: 600; color: var(--color-navy); margin-bottom: 0.35rem;">Contact</div>
                    <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0;">We'll contact you with availability and payment details</p>
                </div>
                <div>
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 50%; background: var(--color-navy-light); color: var(--color-navy-mid); font-weight: 700; font-size: 1rem; margin-bottom: 0.75rem;">3</div>
                    <div style="font-weight: 600; color: var(--color-navy); margin-bottom: 0.35rem;">Confirm</div>
                    <p style="font-size: 0.875rem; color: var(--color-muted); margin: 0;">Once confirmed, we'll issue your tickets</p>
                </div>
            </div>
        </div>

        <!-- Action bar -->
        <div class="confirm-total">
            <div class="confirm-total__left">
                <span class="confirm-total__label">What would you like to do next?</span>
                <span class="confirm-total__sub">Your booking reference is #<?= h($booking->id) ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <?= $this->Html->link('View My Booking', ['action' => 'view', $booking->id], ['class' => 'confirm-total__btn']) ?>
                    <?= $this->Html->link('Search More', ['controller' => 'Pages', 'action' => 'display', 'home'], ['class' => 'confirm-total__btn confirm-total__btn--primary']) ?>
                </div>
            </div>
        </div>

    </div>
</section>