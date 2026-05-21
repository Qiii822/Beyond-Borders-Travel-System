<section class="flight-search-results py-4">
    <div class="container">
        <?php 
        $step = $step ?? 'departure';
        $formatFlightDate = function (?string $date): string {
            if (empty($date)) return 'Any date';
            try {
                return (new DateTimeImmutable($date))->format('l jS F Y');
            } catch (Throwable $e) { return $date; }
        };
        $formatFlightTime = function ($datetime): string {
            if (!$datetime) return '';
            try { return $datetime->format('H:i'); } catch (Throwable $e) { return (string)$datetime; }
        };
        $currentStepNum = $step === 'return' ? 2 : 1;
        $flights = $step === 'return' ? $returnFlights : $outboundFlights;
        $airlines = [];
        $prices = [];
        $durations = [];
        foreach ($flights as $flight) {
            $airlines[$flight->airline->name] = $flight->airline->name;
            $prices[] = (int)$flight->price;
            $duration = $flight->arrival_time->diff($flight->departure_time);
            $durations[] = $duration->h * 60 + $duration->i;
        }
        $minPrice    = !empty($prices)    ? min($prices)    : 0;
        $maxPrice    = !empty($prices)    ? max($prices)    : 1000;
        $minDuration = !empty($durations) ? min($durations) : 0;
        $maxDuration = !empty($durations) ? max($durations) : 600;
        ?>

        <?= $this->element('progress_stepper', [
            'currentStep' => $currentStepNum,
            'roundTrip'   => $roundTrip ?? false,
            'step'        => $step
        ]) ?>

        <div class="page-step-header mb-4">
            <h1 class="flight-step-heading mb-1">
                <?= $step === 'return' ? 'Select Return Flight' : 'Select Departure Flight' ?>
            </h1>
            <p class="text-muted mb-0">
                <?= h($step === 'return'
                    ? ($to_label ?? $to) . ' → ' . ($from_label ?? $from)
                    : ($from_label ?? $from) . ' → ' . ($to_label ?? $to)) ?>
                &nbsp;·&nbsp;
                <?= h($step === 'return' ? $formatFlightDate($return_date) : $formatFlightDate($departure_date)) ?>
            </p>
        </div>

        <div class="row g-4">

            <!--  Sidebar filters  -->
            <?php
            $hasAirlineFilter   = count($airlines) > 1;
            $hasPriceFilter     = $minPrice !== $maxPrice;
            $hasDurationFilter  = $minDuration !== $maxDuration;
            $hasAnyFilter       = $hasAirlineFilter || $hasPriceFilter || $hasDurationFilter;
            ?>

            <?php if ($hasAnyFilter): ?>
            <aside class="col-lg-3">
                <div class="card filter-panel shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Filters</h5>

                        <?php if ($hasAirlineFilter): ?>
                        <div class="mb-3">
                            <label for="filter-airline" class="form-label">Airline</label>
                            <select class="form-select" id="filter-airline">
                                <option value="">All airlines</option>
                                <?php foreach ($airlines as $airline): ?>
                                    <option value="<?= h($airline) ?>"><?= h($airline) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php endif; ?>

                        <?php if ($hasPriceFilter): ?>
                        <div class="mb-3">
                            <label class="form-label">Price Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label for="min-price" class="form-label small">Min: $<span id="min-price-value"><?= h($minPrice) ?></span></label>
                                    <input type="range" class="form-range" id="min-price"
                                        min="<?= h($minPrice) ?>" max="<?= h($maxPrice) ?>" value="<?= h($minPrice) ?>"
                                        oninput="document.getElementById('min-price-value').textContent=this.value">
                                </div>
                                <div class="col-6">
                                    <label for="max-price" class="form-label small">Max: $<span id="max-price-value"><?= h($maxPrice) ?></span></label>
                                    <input type="range" class="form-range" id="max-price"
                                        min="<?= h($minPrice) ?>" max="<?= h($maxPrice) ?>" value="<?= h($maxPrice) ?>"
                                        oninput="document.getElementById('max-price-value').textContent=this.value">
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <?php if ($hasDurationFilter): ?>
                        <div class="mb-3">
                            <label for="max-duration" class="form-label">
                                Max Duration: <span id="duration-value"><?= h(floor($maxDuration/60)) ?>h <?= h($maxDuration%60) ?>m</span>
                            </label>
                            <input type="range" class="form-range" id="max-duration"
                                min="<?= h($minDuration) ?>" max="<?= h($maxDuration) ?>" value="<?= h($maxDuration) ?>"
                                oninput="const m=this.value;document.getElementById('duration-value').textContent=Math.floor(m/60)+'h '+(m%60)+'m'">
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </aside>
            <?php endif; ?>

            <!--  Flight list  -->
            <div class="col-lg-9">
                <?php if (!empty($invalidMessage)): ?>
                    <div class="alert alert-danger"><?= h($invalidMessage) ?></div>
                <?php endif; ?>

                <?php
                $loopFlights   = ($step === 'return') ? $returnFlights   : $outboundFlights;
                $isReturn      = ($step === 'return');
                $emptyMessage  = $isReturn
                    ? 'No return flights found for the requested date and route.'
                    : 'No outbound flights found for this route with the selected filters.';
                ?>

                <?php if ($loopFlights->isEmpty()): ?>
                    <div class="alert alert-warning"><?= h($emptyMessage) ?></div>
                <?php else: ?>
                    <div class="flight-results-list">
                    <?php foreach ($loopFlights as $flight):
                        $isSelected     = $isReturn
                            ? ((string)$selectedReturnId  === (string)$flight->id)
                            : ((string)$selectedOutboundId === (string)$flight->id);
                        $duration       = $flight->arrival_time->diff($flight->departure_time);
                        $durationMins   = $duration->h * 60 + $duration->i;
                        $durationLabel  = $duration->h . 'h ' . str_pad($duration->i, 2, '0', STR_PAD_LEFT) . 'm';
                        $pax            = (int)($passengers ?: 1);
                        $totalPrice     = $pax * (int)$flight->price;

                        $selectQuery = [];
                        if ($isReturn) {
                            if (!empty($selectedOutboundId)) $selectQuery['selected_outbound'] = $selectedOutboundId;
                            $selectQuery['selected_return'] = $flight->id;
                            $selectAction = 'confirm';
                        } else {
                            $selectQuery['selected_outbound'] = $flight->id;
                            if (!empty($selectedReturnId)) $selectQuery['selected_return'] = $selectedReturnId;
                            if ($roundTrip) { $selectQuery['step'] = 'return'; $selectAction = 'results'; }
                            else            { $selectAction = 'confirm'; }
                        }
                        $selectUrl = $this->Url->build(['controller' => 'Flights', 'action' => $selectAction, '?' => $selectQuery]);
                    ?>
                    <article class="flight-card <?= $isSelected ? 'flight-card--selected' : '' ?>"
                             data-airline="<?= h($flight->airline->name) ?>"
                             data-price="<?= h($flight->price) ?>"
                             data-duration="<?= h($durationMins) ?>">

                        <div class="flight-card__airline">
                            <span class="flight-card__airline-name"><?= h($flight->airline->name ?? 'Unknown Airline') ?></span>
                        </div>

                        <div class="flight-card__route">
                            <div class="flight-card__endpoint">
                                <span class="flight-card__time"><?= h($formatFlightTime($flight->departure_time)) ?></span>
                                <span class="flight-card__code"><?= h($flight->departure_airport->code ?? '') ?></span>
                                <span class="flight-card__city"><?= h($flight->departure_airport->city ?? '') ?></span>
                            </div>

                            <div class="flight-card__timeline">
                                <span class="flight-card__duration"><?= h($durationLabel) ?></span>
                                <div class="flight-card__line">
                                    <span class="flight-card__dot"></span>
                                    <span class="flight-card__dot"></span>
                                </div>
                                <span class="flight-card__stops">Non-stop</span>
                            </div>
                            <div class="flight-card__endpoint flight-card__endpoint--right">
                                <span class="flight-card__time"><?= h($formatFlightTime($flight->arrival_time)) ?></span>
                                <span class="flight-card__code"><?= h($flight->arrival_airport->code ?? '') ?></span>
                                <span class="flight-card__city"><?= h($flight->arrival_airport->city ?? '') ?></span>
                            </div>
                        </div>

                        <div class="flight-card__action">
                            <div class="flight-card__pricing">
                                <span class="flight-card__price">$<?= h(number_format($flight->price, 0)) ?></span>
                                <span class="flight-card__per">per person</span>
                                <?php if ($pax > 1): ?>
                                    <span class="flight-card__total">$<?= h(number_format($totalPrice, 0)) ?> total (<?= $pax ?> pax)</span>
                                <?php endif; ?>
                            </div>
                            <a href="<?= $selectUrl ?>"
                               class="flight-card__btn <?= $isSelected ? 'flight-card__btn--selected' : '' ?>">
                                <?php if ($isSelected): ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" width="16" height="16" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 00-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z" clip-rule="evenodd"/></svg>
                                    Selected
                                <?php else: ?>
                                    Select
                                <?php endif; ?>
                            </a>
                        </div>

                    </article>
                    <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- <hr class="my-5">
                <h2>Debug query</h2>
                <pre><?= h(json_encode($this->request->getQuery(), JSON_PRETTY_PRINT)) ?></pre> -->

                <!-- Back navigation -->
                <div class="results-back-bar mt-4">
                    <?php if ($step === 'return'): ?>
                        <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results',
                            '?' => ['step' => 'departure', 'selected_outbound' => $selectedOutboundId]]) ?>"
                           class="confirm-total__btn">← Back to Departure</a>
                    <?php else: ?>
                        <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>"
                           class="confirm-total__btn">← Back to Search</a>
                    <?php endif; ?>
                </div>

            </div><!-- /.col-lg-9 -->
        </div><!-- /.row -->
    </div><!-- /.container -->

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const airlineFilter  = document.getElementById('filter-airline');
        const minPriceFilter = document.getElementById('min-price');
        const maxPriceFilter = document.getElementById('max-price');
        const maxDurFilter   = document.getElementById('max-duration');
        const cards          = document.querySelectorAll('.flight-results-card, .flight-card');

        function filterFlights() {
            const airline  = airlineFilter  ? airlineFilter.value  : '';
            const minPrice = minPriceFilter ? parseInt(minPriceFilter.value) : 0;
            const maxPrice = maxPriceFilter ? parseInt(maxPriceFilter.value) : Infinity;
            const maxDur   = maxDurFilter   ? parseInt(maxDurFilter.value)   : Infinity;

            cards.forEach(c => {
                const show = (airline === '' || c.dataset.airline === airline)
                    && parseInt(c.dataset.price)    >= minPrice
                    && parseInt(c.dataset.price)    <= maxPrice
                    && parseInt(c.dataset.duration) <= maxDur;
                c.style.display = show ? '' : 'none';
            });
        }

        if (airlineFilter)  airlineFilter.addEventListener('change', filterFlights);
        if (minPriceFilter) minPriceFilter.addEventListener('input',  filterFlights);
        if (maxPriceFilter) maxPriceFilter.addEventListener('input',  filterFlights);
        if (maxDurFilter)   maxDurFilter.addEventListener('input',    filterFlights);
    });
    </script>
</section>