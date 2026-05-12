<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FlightBooking $flightBooking
 */
?>
<section class="flight-search-results py-4">
    <div class="container">
        <?= $this->element('progress_stepper', [
            'currentStep' => 5,
            'roundTrip'   => $flightBooking->trip_type === 'return',
        ]) ?>

        <div class="text-center mb-5">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="mb-3 flight-step-heading">Booking Received!</h1>
            <p class="lead text-muted">Thank you for your booking. We have received your request and our team will be in touch shortly.</p>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Booking Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Booking ID:</strong> #<?= h($flightBooking->id) ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-warning">Pending Review</span></p>
                        <p><strong>Submitted:</strong> <?= h($flightBooking->created ? $flightBooking->created->format('l jS F Y \a\t H:i') : 'Just now') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Submitted By:</strong> <?= h(($flightBooking->user->first_name ?? 'Unknown') . ' ' . ($flightBooking->user->last_name ?? '')) ?></p>
                        <p><strong>Email:</strong> <?= h($flightBooking->user->email ?? '') ?></p>
                        <p><strong>Passengers:</strong> <?= h($flightBooking->number_of_passengers) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <?php if (!empty($flightBooking->flight_booking_flights)): ?>
            <?php $fbf = $flightBooking->flight_booking_flights[0] ?>

            <div class="card mb-4 shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0 flight-section-heading">Flight Details</h5>
                </div>
                <div class="card-body">

                    <p class="fw-semibold mb-2">Outbound Flight</p>
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="text-muted small">Airline</div>
                            <div><?= h($fbf->outbound_airline_name) ?></div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">Route</div>
                            <div><?= h($fbf->outbound_departure_airport) ?> → <?= h($fbf->outbound_arrival_airport) ?></div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">Departure</div>
                            <div><?= h($fbf->outbound_departure_time) ?></div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-muted small">Arrival</div>
                            <div><?= h($fbf->outbound_arrival_time) ?></div>
                        </div>
                    </div>

                    <?php if ($flightBooking->trip_type === 'return' && !empty($fbf->return_airline_name)): ?>
                        <hr>
                        <p class="fw-semibold mb-2">Return Flight</p>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-muted small">Airline</div>
                                <div><?= h($fbf->return_airline_name) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-muted small">Route</div>
                                <div><?= h($fbf->return_departure_airport) ?> → <?= h($fbf->return_arrival_airport) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-muted small">Departure</div>
                                <div><?= h($fbf->return_departure_time) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-muted small">Arrival</div>
                                <div><?= h($fbf->return_arrival_time) ?></div>
                            </div>
                        </div>
                    <?php endif ?>

                </div>
            </div>
        <?php endif ?>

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
                        <p class="small text-muted mt-2">Our team will review your booking within 24–48 hours</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">2</div>
                            <span class="step-label">Contact</span>
                        </div>
                        <p class="small text-muted mt-2">We'll contact you with availability and payment details</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">3</div>
                            <span class="step-label">Book</span>
                        </div>
                        <p class="small text-muted mt-2">Once confirmed, we'll issue your tickets</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="confirm-total">
            <div class="confirm-total__left">
                <span class="confirm-total__label">What would you like to do next?</span>
                <span class="confirm-total__sub">Your booking reference is #<?= h($flightBooking->id) ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>" class="confirm-total__btn">View My Profile</a>
                    <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>" class="confirm-total__btn confirm-total__btn--primary">Search More Flights</a>
                </div>
            </div>
        </div>

    </div>
</section>

<style>
    .success-icon {
        font-size: 4rem;
        color: var(--color-success-text);
    }
</style>
