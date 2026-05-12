<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HotelBooking $hotelBooking
 */
?>
<section class="hotel-booking-confirmation py-4">
    <div class="container">
        <?= $this->element('hotel_progress_stepper', ['currentStep' => 4]) ?>

        <div class="text-center mb-5">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="mb-3 flight-step-heading">Payment Confirmed!</h1>
            <p class="lead text-muted">Your payment was successful and your hotel booking is confirmed. A receipt has been sent to your email.</p>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Booking Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Booking ID:</strong> #<?= h($hotelBooking->id) ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-success">Paid &amp; Confirmed</span></p>
                        <p><strong>Submitted:</strong> <?= h($hotelBooking->created ? $hotelBooking->created->format('l jS F Y \a\t H:i') : 'Just now') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Guest:</strong> <?= h(($hotelBooking->user->first_name ?? 'Unknown') . ' ' . ($hotelBooking->user->last_name ?? '')) ?></p>
                        <p><strong>Email:</strong> <?= h($hotelBooking->user->email ?? '') ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Hotel Booking Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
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
                    <div class="col-md-4 mt-3">
                        <div class="text-muted small">Room Type</div>
                        <div><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></div>
                    </div>
                    <div class="col-md-4 mt-3">
                        <div class="text-muted small">Total Paid</div>
                        <div><strong><?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</strong></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">What happens next?</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">✓</div>
                            <span class="step-label">Payment Received</span>
                        </div>
                        <p class="small text-muted mt-2">Your payment has been processed and a receipt sent to your email</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">2</div>
                            <span class="step-label">Booking Issued</span>
                        </div>
                        <p class="small text-muted mt-2">We'll confirm your reservation with the hotel within 24 hours</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">3</div>
                            <span class="step-label">Enjoy Your Stay</span>
                        </div>
                        <p class="small text-muted mt-2">Check in on the day and enjoy your stay!</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="confirm-total">
            <div class="confirm-total__left">
                <span class="confirm-total__label">What would you like to do next?</span>
                <span class="confirm-total__sub">Your booking reference is #<?= h($hotelBooking->id) ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>" class="confirm-total__btn">View My Profile</a>
                    <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>" class="confirm-total__btn confirm-total__btn--primary">Search More Hotels</a>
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
