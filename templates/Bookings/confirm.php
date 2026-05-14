<?php
/**
 * Unified Booking Review Page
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
 * @var \App\Model\Entity\Package|null $package
 * @var array|null $packageSelection
 */

$hasFlight = !empty($selectedOutboundFlight);
$hasHotel  = !empty($hotel);
$hasPackage = !empty($package);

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

$pax         = (int)($passengers ?: 1);
$flightTotal = 0;
$hotelTotal  = 0;
$packageTotal = 0;
$nightCount  = 0;

if ($hasFlight) {
    $outPrice    = (float)$selectedOutboundFlight->price;
    $retPrice    = ($roundTrip && $selectedReturnFlight) ? (float)$selectedReturnFlight->price : 0;
    $flightTotal = ($outPrice + $retPrice) * $pax;
}

if ($hasHotel && !empty($checkIn) && !empty($checkOut)) {
    $nightCount = (new DateTime($checkIn))->diff(new DateTime($checkOut))->days;
    $hotelTotal = (float)$hotel->price_per_night * $nightCount * $guests;
}

if ($hasPackage) {
    $packageTotal = (float)$package->base_price;
}

$grandTotal = $flightTotal + $hotelTotal + $packageTotal;

// Build pre-fill query params for cross-search links.
// When the user has flights, seed the hotel search with those dates/passengers.
// When the user has a hotel, seed the flight search with those dates/guests.
$hotelSearchPrefill = [];
if ($hasFlight && !empty($flightSelection)) {
    $arrivalAirport = $selectedOutboundFlight->arrival_airport ?? null;
    $hotelSearchPrefill = [
        'check_in'   => $flightSelection['departure_date'] ?? '',
        'check_out'  => $flightSelection['return_date'] ?? '',
        'guests'     => $flightSelection['passengers'] ?? 1,
        'city'       => $arrivalAirport->city ?? '',
        'country_id' => $arrivalAirport->country_id ?? '',
    ];
} elseif ($hasHotel && !empty($hotelSelection)) {
    $hotelSearchPrefill = [
        'check_in'  => $hotelSelection['check_in_date'] ?? '',
        'check_out' => $hotelSelection['check_out_date'] ?? '',
        'guests'    => $hotelSelection['guests'] ?? 1,
    ];
}

$flightSearchPrefill = [];
if ($hasHotel && !empty($hotelSelection)) {
    $flightSearchPrefill = [
        'depart'      => $hotelSelection['check_in_date'] ?? '',
        'return-date' => $hotelSelection['check_out_date'] ?? '',
        'passengers'  => $hotelSelection['guests'] ?? 1,
        'trip_type'   => 'return',
    ];
} elseif ($hasFlight && !empty($flightSelection)) {
    $flightSearchPrefill = [
        'depart'      => $flightSelection['departure_date'] ?? '',
        'return-date' => $flightSelection['return_date'] ?? '',
        'passengers'  => $flightSelection['passengers'] ?? 1,
        'trip_type'   => $flightSelection['trip_type'] ?? 'return',
    ];
}
?>

<section class="booking-confirm py-4">
    <div class="admin-table-page">

        <?= $this->element('booking_progress_stepper', [
            'currentStep' => 'review',
            'hasFlight'   => $hasFlight,
            'hasHotel'    => $hasHotel,
            'roundTrip'   => $roundTrip ?? false,
        ]) ?>

        <div style="margin-bottom: 1.5rem;">
            <h1 style="margin: 0; color: #0B1F3B;">Review Your Booking</h1>
            <p style="color: #6b7280; margin: 0.25rem 0 0;">One final look before you fill in your details.</p>
        </div>

        <?php if (!empty($selectionIncomplete)): ?>
            <div style="background: var(--color-warning-bg); border: 1px solid var(--color-warning-border); color: var(--color-warning-text); border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; font-size: 0.95rem;">
                Your outbound flight is selected but your round-trip is not complete.
                Please <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results']) ?>" style="color: var(--color-navy-mid); font-weight: 600;">go back to results</a>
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

            <div class="admin-table-card" style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                    <h2 class="flight-section-heading" style="margin: 0; font-size: 1.1rem;">
                        ✈ Flight<?= count($flightItems) > 1 ? 's' : '' ?>
                    </h2>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results']) ?>"
                           class="btn-action btn-action-view">
                            Change
                        </a>
                        <?= $this->Form->postLink(
                            'Remove',
                            ['controller' => 'Bookings', 'action' => 'removeSelection', 'flight'],
                            [
                                'class'  => 'btn-action btn-action-delete',
                                'confirm' => 'Remove flight from your booking?',
                            ]
                        ) ?>
                    </div>
                </div>

                <?php foreach ($flightItems as $item):
                    $f = $item['flight']; ?>
                    <div style="font-size: 0.8rem; font-weight: 600; color: var(--color-muted); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.5rem;">
                        <?= h($item['label']) ?>
                    </div>
                    <article class="flight-card flight-card--confirm" style="margin-bottom: 1.25rem;">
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

                <div style="font-size: 0.875rem; color: var(--color-muted); padding-top: 0.5rem; border-top: 1px solid var(--color-border-light);">
                    <?= $pax ?> passenger<?= $pax !== 1 ? 's' : '' ?>
                    &middot; <?= $roundTrip ? '2 flights' : '1 flight' ?>
                    &middot; <?= h($seatType ? ucwords(strtolower(str_replace('_', ' ', $seatType))) : 'Any class') ?>
                    &middot; <strong style="color: var(--color-navy);">$<?= h(number_format($flightTotal, 0)) ?> total</strong>
                </div>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ HOTEL SECTION ═══════════════ -->
        <?php if ($hasHotel): ?>
            <div class="admin-table-card" style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                    <h2 class="flight-section-heading" style="margin: 0; font-size: 1.1rem;">🏨 Hotel</h2>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <a href="<?= $this->Url->build([
                            'controller' => 'Hotels',
                            'action'     => 'results',
                            '?' => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests],
                        ]) ?>" class="btn-action btn-action-view">
                            Change
                        </a>
                        <?= $this->Form->postLink(
                            'Remove',
                            ['controller' => 'Bookings', 'action' => 'removeSelection', 'hotel'],
                            [
                                'class'   => 'btn-action btn-action-delete',
                                'confirm' => 'Remove hotel from your booking?',
                            ]
                        ) ?>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; padding: 1rem; background: var(--color-surface); border-radius: 10px; border: 1px solid var(--color-border-light); margin-bottom: 1rem;">
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Hotel</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h($hotel->name) ?></div>
                        <div style="font-size: 0.875rem; color: var(--color-muted);"><?= h($hotel->city) ?><?= $hotel->country ? ', ' . h($hotel->country->country_name) : '' ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Check-in</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h($checkIn) ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Check-out</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h($checkOut) ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Guests</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= h($guests) ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Nights</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= $nightCount ?></div>
                    </div>
                    <div>
                        <div style="font-size: 0.8rem; color: var(--color-muted); margin-bottom: 0.2rem;">Per night</div>
                        <div style="font-weight: 600; color: var(--color-navy);"><?= $this->Number->currency($hotel->price_per_night, 'AUD') ?></div>
                    </div>
                </div>

                <div style="font-size: 0.875rem; color: var(--color-muted); padding-top: 0.5rem; border-top: 1px solid var(--color-border-light);">
                    <?= $nightCount ?> night<?= $nightCount !== 1 ? 's' : '' ?>
                    &middot; <?= $guests ?> guest<?= $guests !== 1 ? 's' : '' ?>
                    &middot; <strong style="color: var(--color-navy);"><?= $this->Number->currency($hotelTotal, 'AUD') ?> total</strong>
                </div>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ PACKAGE SECTION ═══════════════ -->
        <?php if ($hasPackage): ?>
            <div class="admin-table-card" style="margin-bottom: 1.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.25rem;">
                    <h2 class="flight-section-heading" style="margin: 0; font-size: 1.1rem;">📦 Package</h2>
                    <div style="display: flex; gap: 0.5rem; align-items: center;">
                        <a href="<?= $this->Url->build(['controller' => 'Packages', 'action' => 'view', $package->id]) ?>"
                           class="btn-action btn-action-view">
                            View Details
                        </a>
                        <?= $this->Form->postLink(
                            'Remove',
                            ['controller' => 'Bookings', 'action' => 'removeSelection', 'package'],
                            [
                                'class'   => 'btn-action btn-action-delete',
                                'confirm' => 'Remove package from your booking?',
                            ]
                        ) ?>
                    </div>
                </div>

                <div style="padding: 1rem; background: var(--color-surface); border-radius: 10px; border: 1px solid var(--color-border-light); margin-bottom: 1rem;">
                    <div style="font-weight: 600; color: var(--color-navy); margin-bottom: 0.5rem;"><?= h($package->name) ?></div>
                    <div style="font-size: 0.875rem; color: var(--color-muted); margin-bottom: 0.75rem;">ID: <?= h($package->id) ?></div>
                    <?php if ($package->description): ?>
                        <div style="font-size: 0.875rem; color: var(--color-text); margin-bottom: 0.75rem;"><?= h($package->description) ?></div>
                    <?php endif; ?>
                    <div style="font-weight: 600; color: var(--color-navy);"><?= $this->Number->currency($package->base_price, 'AUD') ?></div>
                </div>

                <div style="font-size: 0.875rem; color: var(--color-muted); padding-top: 0.5rem; border-top: 1px solid var(--color-border-light);">
                    <strong style="color: var(--color-navy);"><?= $this->Number->currency($packageTotal, 'AUD') ?> total</strong>
                </div>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ ADD MISSING COMPONENT ═══════════════ -->
        <?php $hasConflict = $hasPackage && ($hasFlight || $hasHotel); ?>
        <?php if (!$hasConflict && !$hasFlight && $hasHotel): ?>
            <div style="background: var(--color-info-bg); border: 1px solid var(--color-info-border); color: var(--color-info-text); border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                <span><strong>Need a flight too?</strong> Keep your hotel and add flights before submitting.</span>
                <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search', '?' => $flightSearchPrefill]) ?>" class="primary-btn" style="padding: 7px 16px; font-size: 0.875rem;">Search Flights</a>
            </div>
        <?php elseif (!$hasConflict && $hasFlight && !$hasHotel): ?>
            <div style="background: var(--color-info-bg); border: 1px solid var(--color-info-border); color: var(--color-info-text); border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
                <span><strong>Need a hotel too?</strong> Keep your flights and add accommodation before submitting.</span>
                <a href="<?= $this->Url->build(['controller' => 'Hotels', 'action' => 'search', '?' => $hotelSearchPrefill]) ?>" class="primary-btn" style="padding: 7px 16px; font-size: 0.875rem;">Search Hotels</a>
            </div>
        <?php endif; ?>

        <!-- ═══════════════ CONFLICT WARNING ═══════════════ -->
        <?php if ($hasConflict): ?>
            <div style="background: var(--color-danger-bg, #fef2f2); border: 1px solid var(--color-danger-border, #fca5a5); color: var(--color-danger-text, #991b1b); border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem;">
                <div style="font-weight: 600; margin-bottom: 0.4rem;">⚠ Packages cannot be booked alongside individual flights or hotels.</div>
                <div style="font-size: 0.9rem; margin-bottom: 0.75rem;">Please remove your package, or remove your individual flight/hotel, before continuing.</div>
                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <?= $this->Form->postLink(
                        'Remove package',
                        ['controller' => 'Bookings', 'action' => 'removeSelection', 'package'],
                        [
                            'class'   => 'btn-action btn-action-delete',
                            'confirm' => 'Remove the package and keep your individual selections?',
                        ]
                    ) ?>
                    <?php if ($hasFlight): ?>
                        <?= $this->Form->postLink(
                            'Remove flight',
                            ['controller' => 'Bookings', 'action' => 'removeSelection', 'flight'],
                            [
                                'class'   => 'btn-action btn-action-delete',
                                'confirm' => 'Remove the flight and keep your package?',
                            ]
                        ) ?>
                    <?php endif; ?>
                    <?php if ($hasHotel): ?>
                        <?= $this->Form->postLink(
                            'Remove hotel',
                            ['controller' => 'Bookings', 'action' => 'removeSelection', 'hotel'],
                            [
                                'class'   => 'btn-action btn-action-delete',
                                'confirm' => 'Remove the hotel and keep your package?',
                            ]
                        ) ?>
                    <?php endif; ?>
                </div>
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
        } elseif ($hasPackage) {
            $backUrl = $this->Url->build(['controller' => 'Packages', 'action' => 'view', $package->id]);
        }
        ?>
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label">
                    <?= $this->Number->currency($grandTotal, 'AUD') ?>
                </span>
                <span class="confirm-total__sub">
                    <?php
                    $parts = [];
                    if ($hasFlight) $parts[] = $pax . ' passenger' . ($pax !== 1 ? 's' : '');
                    if ($hasHotel)  $parts[] = $nightCount . ' night' . ($nightCount !== 1 ? 's' : '');
                    if ($hasPackage) $parts[] = 'package';
                    echo implode(' · ', $parts);
                    ?>
                </span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $backUrl ?>" class="confirm-total__btn">← Back</a>
                    <?php if (!$hasConflict): ?>
                        <a href="<?= $this->Url->build(['controller' => 'Bookings', 'action' => 'information']) ?>"
                           class="confirm-total__btn confirm-total__btn--primary">
                            Continue to Information
                        </a>
                    <?php else: ?>
                        <button class="confirm-total__btn confirm-total__btn--primary" disabled
                                title="Resolve the conflict above before continuing."
                                style="opacity: 0.45; cursor: not-allowed;">
                            Continue to Information
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</section>