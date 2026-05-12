<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Hotel $hotel
 * @var string|null $checkIn
 * @var string|null $checkOut
 * @var int $guests
 */
?>
<section class="hotel-confirmation py-4">
    <div class="container">
        <?php
        $formatDate = function ($date): string {
            if (!$date) return '';
            try {
                return (new DateTimeImmutable($date))->format('l jS F Y');
            } catch (Throwable $e) {
                return $date;
            }
        };

        $nights = 0;
        $totalPrice = 0;
        if (!empty($checkIn) && !empty($checkOut)) {
            $checkInDt = new DateTime($checkIn);
            $checkOutDt = new DateTime($checkOut);
            $nights = $checkOutDt->diff($checkInDt)->days;
            $totalPrice = $hotel->price_per_night * $nights * $guests;
        }
        ?>

        <?= $this->element('hotel_progress_stepper', ['currentStep' => 2]) ?>

        <div class="page-step-header mb-4">
            <h1 class="flight-step-heading mb-1">Review Your Hotel Booking</h1>
            <p class="text-muted mb-0">Confirm your selection before providing guest information</p>
        </div>

        <?php $flightSelection = $this->request->getSession()->read('FlightSelection'); ?>
        <?php
            $flightSearchQuery = [
                'depart' => $checkIn,
                'passengers' => $guests,
                'trip_type' => !empty($checkOut) ? 'return' : 'one-way',
            ];
            if (!empty($checkOut)) {
                $flightSearchQuery['return-date'] = $checkOut;
            }
            $flightSearchUrl = $this->Url->build(['controller' => 'Flights', 'action' => 'search', '?' => $flightSearchQuery]);
        ?>
        <?php if (empty($flightSelection)): ?>
            <div class="alert alert-info mb-4">
                <strong>Need a flight too?</strong>
                Keep your selected hotel and add flights before submitting.
                <a href="<?= $flightSearchUrl ?>" class="btn btn-sm btn-primary ms-3">Search Flights</a>
            </div>
        <?php else: ?>
            <div class="alert alert-success mb-4">
                <strong>Flight selection already present.</strong>
                Continue to information to complete your combined flight and hotel booking.
            </div>
        <?php endif; ?>

        <!-- Hotel Details Card -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Hotel Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="text-muted small">Hotel Name</div>
                        <div><?= h($hotel->name) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Location</div>
                        <div><?= h($hotel->city) ?> <?= $hotel->country ? h($hotel->country->country_name) : '' ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Check In</div>
                        <div><?= h($checkIn) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Check Out</div>
                        <div><?= h($checkOut) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Guests</div>
                        <div><?= h($guests) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pricing Summary -->
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label"><?= $this->Number->currency($totalPrice, 'AUD') ?></span>
                <span class="confirm-total__sub"><?= $nights ?> night<?= $nights != 1 ? 's' : '' ?> · <?= $guests ?> guest<?= $guests != 1 ? 's' : '' ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build(['controller' => 'Hotels', 'action' => 'results', '?' => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests]]) ?>" class="confirm-total__btn">← Back</a>
                    <a href="<?= $this->Url->build(['controller' => 'Bookings', 'action' => 'information']) ?>" class="confirm-total__btn confirm-total__btn--primary">Continue to Information</a>
                </div>
            </div>
        </div>
    </div>
</section>
