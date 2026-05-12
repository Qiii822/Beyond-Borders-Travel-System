<?php
/**
 * @var \App\View\AppView $this
 * @var string $from
 * @var string $to
 * @var string $from_label
 * @var string $to_label
 * @var string $departure_date
 * @var string $return_date
 * @var string $seat_type
 * @var string $passengers
 * @var string $airline_id
 * @var string $max_price
 * @var \App\Model\Entity\Flight $selectedOutboundFlight
 * @var \App\Model\Entity\Flight|null $selectedReturnFlight
 * @var bool $roundTrip
 * @var bool $selectionIncomplete
 */
?>
<section class="flight-confirmation py-4">
    <div class="container">
        <?php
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
        $pax        = (int)($passengers ?: 1);
        $outPrice   = (int)$selectedOutboundFlight->price;
        $retPrice   = ($roundTrip && $selectedReturnFlight) ? (int)$selectedReturnFlight->price : 0;
        $totalPrice = ($outPrice + $retPrice) * $pax;
        ?>

        <?= $this->element('progress_stepper', [
            'currentStep' => 3,
            'roundTrip'   => $roundTrip ?? false
        ]) ?>

        <div class="page-step-header mb-4">
            <h1 class="flight-step-heading mb-1">Review Your Journey</h1>
            <p class="text-muted mb-0">One final look at your flight selection before we secure your seats.</p>
        </div>

        <?php $hotelSelection = $this->request->getSession()->read('HotelSelection'); ?>
        <?php if (empty($hotelSelection)): ?>
            <div class="alert alert-info mb-4">
                <strong>Need a hotel too?</strong>
                Keep your selected flights and add accommodation before you submit.
                <a href="<?= $this->Url->build(['controller' => 'Hotels', 'action' => 'search']) ?>" class="btn btn-sm btn-primary ms-3">Search Hotels</a>
            </div>
        <?php else: ?>
            <div class="alert alert-success mb-4">
                <strong>Hotel selection already present.</strong>
                Continue to information to complete your combined flight and hotel booking.
            </div>
        <?php endif; ?>

        <?php if (!empty($selectionIncomplete)): ?>
            <div class="alert alert-warning mb-4">
                Your outbound flight is selected, but your round-trip itinerary is not complete. Please return to the results page to select a return flight.
            </div>
        <?php endif; ?>

        <?php
        $flights = [
            ['label' => 'Departure flight', 'flight' => $selectedOutboundFlight],
        ];
        if ($roundTrip && $selectedReturnFlight) {
            $flights[] = ['label' => 'Return flight', 'flight' => $selectedReturnFlight];
        }
        ?>

        <div class="confirm-flights">
        <?php foreach ($flights as $item):
            $f = $item['flight'];
        ?>
            <h2 class="flight-section-heading"><?= h($item['label']) ?></h2>
            <article class="flight-card flight-card--confirm mb-4">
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
        </div>

        <!-- Total cost bar with actions -->
        <?php
        $backQuery = ['selected_outbound' => $selectedOutboundFlight->id];
        if ($roundTrip && $selectedReturnFlight) {
            $backQuery['selected_return'] = $selectedReturnFlight->id;
            $backQuery['step'] = 'return';
        }
        $infoUrl = $this->Url->build(['controller' => 'Bookings', 'action' => 'information']);
        $backUrl  = $this->Url->build(['controller' => 'Flights', 'action' => 'results', '?' => $backQuery]);
        ?>
        <div class="confirm-total">
            <div class="confirm-total__left">
                <span class="confirm-total__label">$<?= h(number_format($totalPrice, 0)) ?></span>
                <span class="confirm-total__sub"><?= $pax ?> passenger<?= $pax !== 1 ? 's' : '' ?> · <?= $roundTrip ? '2 flights' : '1 flight' ?> · <?= h($seat_type ? ucwords(strtolower(str_replace('_', ' ', $seat_type))) : 'Any class') ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $backUrl ?>" class="confirm-total__btn">← Back</a>
                    <a href="<?= $infoUrl ?>" class="confirm-total__btn confirm-total__btn--primary">Continue to Information</a>
                </div>
            </div>
        </div>
    </div>
</section>