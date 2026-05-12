<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking
 */
?>
<section class="booking-confirmation py-4">
    <div class="container">
        <div class="text-center mb-5">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="mb-3 flight-step-heading">Booking Sent Successfully!</h1>
            <p class="lead text-muted">Thank you for your booking. We have received your request and will get back to you soon.</p>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Booking Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Booking ID:</strong> #<?= h($booking->id) ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-warning"><?= h(ucfirst($booking->status)) ?></span></p>
                        <p><strong>Submitted:</strong> <?= h($booking->created ? $booking->created->format('l jS F Y \a\t H:i') : ($booking->date ?? 'Just now')) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Submitted By:</strong> <?= h(trim(($booking->first_name ?? 'Unknown') . ' ' . ($booking->last_name ?? ''))) ?></p>
                        <p><strong>Email:</strong> <?= h($booking->email ?? '') ?></p>
                        <?php if (!empty($booking->booking_passengers)): ?>
                        <p><strong>Passengers:</strong> <?= h(count($booking->booking_passengers)) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($booking->flight_bookings)): ?>
            <?php foreach ($booking->flight_bookings as $flightBooking): ?>
                <div class="card mb-4 shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0 flight-section-heading">Flight Booking Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-muted small">Trip Type</div>
                                <div><?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Cabin</div>
                                <div><?= h(ucfirst($flightBooking->cabin_type ?? '—')) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Passengers</div>
                                <div><?= h($flightBooking->number_of_passengers) ?></div>
                            </div>
                        </div>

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
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($booking->hotel_bookings)): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0 flight-section-heading">Hotel Booking Information</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($booking->hotel_bookings as $hotelBooking): ?>
                        <div class="row gy-3">
                            <div class="col-md-4">
                                <div class="text-muted small">Hotel</div>
                                <div><?= $hotelBooking->hasValue('hotel') ? h($hotelBooking->hotel->name) : 'Not specified' ?></div>
                            </div>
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
                            <div class="col-md-4">
                                <div class="text-muted small">Total Price</div>
                                <div><strong><?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</strong></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($booking->special_requests)): ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0 flight-section-heading">Special Requests</h5>
                </div>
                <div class="card-body">
                    <?= $this->Text->autoParagraph(h($booking->special_requests)) ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">What happens next?</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">1</div>
                            <span class="step-label">Review</span>
                        </div>
                        <p class="small text-muted mt-2">Our team will review your booking within 24-48 hours</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">2</div>
                            <span class="step-label">Contact</span>
                        </div>
                        <p class="small text-muted mt-2">We'll contact you with availability and pricing details</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">3</div>
                            <span class="step-label">Confirm</span>
                        </div>
                        <p class="small text-muted mt-2">Once we have everything we need, we will confirm your booking</p>
                    </div>
                </div>
            </div>
        </div>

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
