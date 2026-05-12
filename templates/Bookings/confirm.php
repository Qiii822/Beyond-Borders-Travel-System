<?php
/**
 * Unified Booking Review Page
 *
 * Shown after any confirm step (Flights::confirm or Hotels::confirm).
 * Renders whatever is currently in session: flight only, hotel only, or both.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight|null $selectedOutboundFlight
 * @var \App\Model\Entity\Flight|null $selectedReturnFlight
 * @var bool    $roundTrip
 * @var bool    $selectionIncomplete
 * @var int     $passengers
 * @var string|null $seatType
 * @var \App\Model\Entity\Hotel|null $hotel
 * @var string|null $checkIn
 * @var string|null $checkOut
 * @var int     $guests
 * @var array|null $flightSelection
 * @var array|null $hotelSelection
 */

$hasFlight = !empty($selectedOutboundFlight);
$hasHotel  = !empty($hotel);

$formatTime = function ($datetime): string {
    if (!$datetime) return '';
    try { return $datetime->format('H:i'); } catch (Throwable $e) { return (string)$datetime; }
};
$formatDate = function ($datetime): string {
    if (!$datetime) return '';
    try { return $datetime->format('l jS F Y'); } catch (Throwable $e) { return (string)$datetime; }
};
$durationLabel = function ($flight): string {
    $d = $flight->arrival_time->diff($flight->departure_time);
    return $d->h . 'h ' . str_pad($d->i, 2, '0', STR_PAD_LEFT) . 'm';
};

// Pricing totals
$pax          = (int)($passengers ?: 1);
$flightTotal  = 0;
$hotelTotal   = 0;
$nightCount   = 0;

if ($hasFlight) {
    $outPrice    = (float)$selectedOutboundFlight->price;
    $retPrice    = ($roundTrip && $selectedReturnFlight) ? (float)$selectedReturnFlight->price : 0;
    $flightTotal = ($outPrice + $retPrice) * $pax;
}

if ($hasHotel && !empty($checkIn) && !empty($checkOut)) {
    $nightCount = (new DateTime($checkIn))->diff(new DateTime($checkOut))->days;
    $hotelTotal = (float)$hotel->price_per_night * $nightCount * $guests;
}

$grandTotal = $flightTotal + $hotelTotal;
?>

<section class="booking-confirm py-4">
    <div class="container">

        <?= $this->element('booking_progress_stepper', [
            'currentStep' => 'review',
            'hasFlight'   => $hasFlight,
            'hasHotel'    => $hasHotel,
            'roundTrip'   => $roundTrip ?? false,
        ]) ?>

        <div class="page-step-header mb-4">
            <h1 class="flight-step-heading mb-1">Review Your Booking</h1>
            <p class="text-muted mb-0">One final look before you fill in your details.</p>
        </div>

        <?php if (!empty($selectionIncomplete)): ?>
            <div class="alert alert-warning mb-4">
                Your outbound flight is selected but your round-trip is not complete.
                Please <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results']) ?>">go back to results</a>
                to choose a return flight.
            </div>
        <?php endif; ?>

        <!-- ═══════════════ FLIGHT SECTION ═══════════════ -->
        <?php if ($hasFlight): ?>
            <?php
            $flightItems = [['label' => 'Departure Flight', 'flight' => $selectedOutboundFlight]];
            if ($roundTrip && $selectedReturnFlight) {
                $flightItems[] = ['label' => 'Return Flight', 'flight' => $selectedReturnFlight];
            }
            ?>

            <div class="confirm-section mb-4">
                <div class="confirm-section__header d-flex justify-content-between align-items-center mb-3">
                    <h2 class="flight-section-heading mb-0">
                        ✈ Flight<?= count($flightItems) > 1 ? 's' : '' ?>
                    </h2>
                    <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results']) ?>"
                       class="btn btn-sm btn-outline-secondary">
                        Change Flights
                    </a>
                </div>

                <?php foreach ($flightItems as $item):
                    $f = $item['flight']; ?>
                    <h3 class="h6 text-muted mb-2"><?= h($item['label']) ?></h3>
                    <article class="flight-card flight-card--confirm mb-3">
                        <div class="flight-card__airline">
                            <span class="flight-card__airline-name"><?= h($f->airline->name ?? 'Unknown Airline') ?></span>
                        </div>
                        <div class="flight-card__route">
                            <div class="flight-card__endpoint">
                                <span class="flight-card__time"><?= h($formatTime($f->departure_time)) ?></span>
                                <span class="flight-card__code"><?= h($f->departure_airport->code ?? '') ?></span>
                                <span class="flight-card__city"><?= h($f->departure_airport->city ?? '') ?></span>
                                <span class="flight-card__date"><?= h($formatDate($f->departure_time)) ?></span>
                            </div>
                            <div class="flight-card__timeline">
                                <span class="flight-card__duration"><?= h($durationLabel($f)) ?></span>
                                <div class="flight-card__line">
                                    <span class="flight-card__dot flight-card__dot--left"></span>
                                    <span class="flight-card__dot flight-card__dot--right"></span>
                                </div>
                                <span class="flight-card__stops">Non-stop</span>
                            </div>
                            <div class="flight-card__endpoint flight-card__endpoint--right">
                                <span class="flight-card__time"><?= h($formatTime($f->arrival_time)) ?></span>
                                <span class="flight-card__code"><?= h($f->arrival_airport->code ?? '') ?></span>
                                <span class="flight-card__city"><?= h($f->arrival_airport->city ?? '') ?></span>
                                <span class="flight-card__date"><?= h($formatDate($f->arrival_time)) ?></span>
                            </div>
                        </div>
                        <div class="flight-card__action">
                            <div class="flight-card__pricing">
                                <span class="flight-card__price">$<?= h(number_format($f->price, 0)) ?></span>
                                <span class="flight-card__per">per person</span>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>

                <div class="text-muted small mb-2">
                    <?= $pax ?> passenger<?= $pax !== 1 ? 's' : '' ?>
                    · <?= $roundTrip ? '2 flights' : '1 flight' ?>
                    · <?= h($seatType ? ucwords(strtolower(str_replace('_', ' ', $seatType))) : 'Any class') ?>
                    · <strong>$<?= h(number_format($flightTotal, 0)) ?> total</strong>
                </div>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ HOTEL SECTION ═══════════════ -->
        <?php if ($hasHotel): ?>
            <div class="confirm-section mb-4">
                <div class="confirm-section__header d-flex justify-content-between align-items-center mb-3">
                    <h2 class="flight-section-heading mb-0">🏨 Hotel</h2>
                    <a href="<?= $this->Url->build([
                        'controller' => 'Hotels',
                        'action'     => 'results',
                        '?' => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests],
                    ]) ?>" class="btn btn-sm btn-outline-secondary">
                        Change Hotel
                    </a>
                </div>

                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="text-muted small">Hotel</div>
                                <div class="fw-semibold"><?= h($hotel->name) ?></div>
                                <div class="text-muted small"><?= h($hotel->city) ?><?= $hotel->country ? ', ' . h($hotel->country->country_name) : '' ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-muted small">Check-in</div>
                                <div><?= h($checkIn) ?></div>
                            </div>
                            <div class="col-md-3">
                                <div class="text-muted small">Check-out</div>
                                <div><?= h($checkOut) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Guests</div>
                                <div><?= h($guests) ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Nights</div>
                                <div><?= $nightCount ?></div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-muted small">Price per night</div>
                                <div><?= $this->Number->currency($hotel->price_per_night, 'AUD') ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-muted small mb-2">
                    <?= $nightCount ?> night<?= $nightCount !== 1 ? 's' : '' ?>
                    · <?= $guests ?> guest<?= $guests !== 1 ? 's' : '' ?>
                    · <strong><?= $this->Number->currency($hotelTotal, 'AUD') ?> total</strong>
                </div>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ ADD MISSING COMPONENT ═══════════════ -->
        <?php if (!$hasFlight && $hasHotel): ?>
            <div class="alert alert-info mb-4">
                <strong>Need a flight too?</strong>
                Keep your hotel and add flights before submitting.
                <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search']) ?>"
                   class="btn btn-sm btn-primary ms-3">Search Flights</a>
            </div>
        <?php elseif ($hasFlight && !$hasHotel): ?>
            <div class="alert alert-info mb-4">
                <strong>Need a hotel too?</strong>
                Keep your flights and add accommodation before submitting.
                <a href="<?= $this->Url->build(['controller' => 'Hotels', 'action' => 'search']) ?>"
                   class="btn btn-sm btn-primary ms-3">Search Hotels</a>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ TOTAL BAR ═══════════════ -->
        <?php
        $backUrl = '#';
        if ($hasFlight) {
            $backQuery = ['selected_outbound' => $selectedOutboundFlight->id];
            if ($roundTrip && $selectedReturnFlight) {
                $backQuery['selected_return'] = $selectedReturnFlight->id;
                $backQuery['step'] = 'return';
            }
            $backUrl = $this->Url->build(['controller' => 'Flights', 'action' => 'results', '?' => $backQuery]);
        } elseif ($hasHotel) {
            $backUrl = $this->Url->build([
                'controller' => 'Hotels',
                'action'     => 'results',
                '?' => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests],
            ]);
        }
        ?>
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label">
                    <?= ($hasFlight && $hasHotel)
                        ? '$' . h(number_format($grandTotal, 0)) . ' total'
                        : ($hasFlight ? '$' . h(number_format($flightTotal, 0)) : $this->Number->currency($hotelTotal, 'AUD'))
                    ?>
                </span>
                <span class="confirm-total__sub">
                    <?php
                    $parts = [];
                    if ($hasFlight) $parts[] = $pax . ' passenger' . ($pax !== 1 ? 's' : '');
                    if ($hasHotel)  $parts[] = $nightCount . ' night' . ($nightCount !== 1 ? 's' : '');
                    echo implode(' · ', $parts);
                    ?>
                </span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $backUrl ?>" class="confirm-total__btn">← Back</a>
                    <a href="<?= $this->Url->build(['controller' => 'Bookings', 'action' => 'information']) ?>"
                       class="confirm-total__btn confirm-total__btn--primary">
                        Continue to Information
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>