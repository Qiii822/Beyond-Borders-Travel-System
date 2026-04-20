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
        $formatFlightDate = function (?string $date): string {
            if (empty($date)) {
                return 'Any date';
            }
            try {
                $dt = new DateTimeImmutable($date);
                return $dt->format('l jS F Y');
            } catch (Throwable $e) {
                return $date;
            }
        };
        $formatFlightTime = function ($datetime): string {
            if (!$datetime) {
                return '';
            }
            try {
                return $datetime->format('l jS F Y H:i');
            } catch (Throwable $e) {
                return (string)$datetime;
            }
        };
        ?>

        <?= $this->element('progress_stepper', [
            'currentStep' => 3,
            'roundTrip' => $roundTrip ?? false
        ]) ?>

        <h1 class="mb-4 flight-step-heading">Review Your Journey</h1>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-3">Please review your selected flights before sending your enquiry.</p>
                <?php if (!empty($selectionIncomplete)): ?>
                    <div class="alert alert-warning">
                        Your outbound flight is selected, but your round-trip itinerary is not complete. Please return to the results page to select a return flight.
                    </div>
                <?php endif; ?>
                <h5 class="card-title mb-3">Trip summary</h5>
                <p class="mb-1"><strong>Route:</strong> <?= h($from_label ?? $from) ?> → <?= h($to_label ?? $to) ?></p>
                <p class="mb-1"><strong>Depart:</strong> <?= h($formatFlightDate($departure_date)) ?></p>
                <p class="mb-1"><strong>Return:</strong> <?= h($roundTrip ? $formatFlightDate($return_date) : 'One-way') ?></p>
                <p class="mb-1"><strong>Passengers:</strong> <?= h($passengers ?: 1) ?></p>
                <p class="mb-0"><strong>Cabin:</strong> <?= h($seat_type ? ucwords(strtolower(str_replace('_', ' ', $seat_type))) : 'Any class') ?></p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card flight-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Outbound flight</h5>
                        <p><strong><?= h($selectedOutboundFlight->airline->name ?? 'Unknown Airline') ?></strong></p>
                        <p><?= h($selectedOutboundFlight->departure_airport->code ?? '') ?> → <?= h($selectedOutboundFlight->arrival_airport->code ?? '') ?></p>
                        <p><?= h($formatFlightTime($selectedOutboundFlight->departure_time)) ?> → <?= h($formatFlightTime($selectedOutboundFlight->arrival_time)) ?></p>
                        <p><strong>Price:</strong> $<?= h(number_format($selectedOutboundFlight->price, 0)) ?> per passenger</p>
                    </div>
                </div>
            </div>
            <?php if ($roundTrip && $selectedReturnFlight): ?>
                <div class="col-lg-6">
                    <div class="card flight-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Return flight</h5>
                            <p><strong><?= h($selectedReturnFlight->airline->name ?? 'Unknown Airline') ?></strong></p>
                            <p><?= h($selectedReturnFlight->departure_airport->code ?? '') ?> → <?= h($selectedReturnFlight->arrival_airport->code ?? '') ?></p>
                            <p><?= h($formatFlightTime($selectedReturnFlight->departure_time)) ?> → <?= h($formatFlightTime($selectedReturnFlight->arrival_time)) ?></p>
                            <p><strong>Price:</strong> $<?= h(number_format($selectedReturnFlight->price, 0)) ?> per passenger</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Total estimated cost</h5>
                <?php $totalPrice = ((int)$selectedOutboundFlight->price + ($roundTrip && $selectedReturnFlight ? (int)$selectedReturnFlight->price : 0)) * ((int)$passengers ?: 1); ?>
                <p class="fs-4">$<?= h(number_format($totalPrice, 0)) ?></p>
            </div>
        </div>

        <div class="d-grid gap-3">
            <?php $infoQuery = ['from' => $from, 'to' => $to, 'depart' => $departure_date, 'return-date' => $return_date, 'airline_id' => $airline_id, 'seat_type' => $seat_type, 'passengers' => $passengers, 'max_price' => $max_price, 'selected_outbound' => $selectedOutboundFlight->id, 'trip_type' => $trip_type];
            if (!empty($selectedReturnFlight)) {
                $infoQuery['selected_return'] = $selectedReturnFlight->id;
            }
            ?>
            <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'information', '?' => $infoQuery]) ?>" class="btn btn-primary btn-lg">Continue to Information</a>
            <?php $backQuery = ['from' => $from, 'to' => $to, 'depart' => $departure_date, 'return-date' => $return_date, 'airline_id' => $airline_id, 'seat_type' => $seat_type, 'passengers' => $passengers, 'max_price' => $max_price, 'selected_outbound' => $selectedOutboundFlight->id, 'trip_type' => $trip_type];
            if (!empty($selectedReturnFlight)) {
                $backQuery['selected_return'] = $selectedReturnFlight->id;
            }
            ?>
            <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results', '?' => $backQuery]) ?>" class="btn btn-outline-secondary">Back to selection</a>
        </div>
    </div>
</section>
