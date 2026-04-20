<section class="flight-search-results py-4">
    <div class="container">
        <?php 
        $step = $step ?? 'departure';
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
        $minPrice = !empty($prices) ? min($prices) : 0;
        $maxPrice = !empty($prices) ? max($prices) : 1000;
        $minDuration = !empty($durations) ? min($durations) : 0;
        $maxDuration = !empty($durations) ? max($durations) : 600;
        ?>
        
        <!-- Progress Indicator -->
        <div class="progress-stepper mb-5">
            <div class="progress-steps">
                <div class="progress-step <?= $currentStepNum >= 1 ? 'active' : '' ?>">
                    <div class="step-circle">1</div>
                    <div class="step-label">Depart</div>
                </div>
                <div class="progress-line <?= $currentStepNum >= 2 ? 'active' : '' ?>"></div>
                <div class="progress-step <?= $currentStepNum >= 2 ? 'active' : '' ?>">
                    <div class="step-circle">2</div>
                    <div class="step-label">Return</div>
                </div>
                <div class="progress-line <?= $currentStepNum >= 3 ? 'active' : '' ?>"></div>
                <div class="progress-step <?= $currentStepNum >= 3 ? 'active' : '' ?>">
                    <div class="step-circle">3</div>
                    <div class="step-label">Review</div>
                </div>
                <div class="progress-line <?= $currentStepNum >= 4 ? 'active' : '' ?>"></div>
                <div class="progress-step <?= $currentStepNum >= 4 ? 'active' : '' ?>">
                    <div class="step-circle">4</div>
                    <div class="step-label">Enquire</div>
                </div>
            </div>
        </div>
        
        <div class="page-step-header mb-4">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
                <div>
                    <div class="text-uppercase text-secondary fw-semibold small mb-2">
                        <?= $step === 'return' ? 'Step 2 of 3' : 'Step 1 of ' . ($roundTrip ? '3' : '2') ?>
                    </div>
                    <h1 class="mb-0">
                        <?= $step === 'return' ? 'Select your return flight' : 'Select your departure flight' ?>
                    </h1>
                </div>
            </div>
            <p class="text-muted mb-0">
                <?= h($step === 'return' ? ($to_label ?? $to) . ' to ' . ($from_label ?? $from) : ($from_label ?? $from) . ' to ' . ($to_label ?? $to)) ?>
                • <?= h($step === 'return' ? ($return_date ?: 'Any date') : ($departure_date ?: 'Any date')) ?>
            </p>
        </div>

        <div class="row g-4">
            <aside class="col-lg-3">
                <div class="card filter-panel shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Filters</h5>

                        <div class="mb-3">
                            <label for="filter-airline" class="form-label">Airline</label>
                            <select class="form-select" id="filter-airline">
                                <option value="">All airlines</option>
                                <?php foreach ($airlines as $airline): ?>
                                    <option value="<?= h($airline) ?>"><?= h($airline) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Price Range</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label for="min-price" class="form-label small">Min: $<span id="min-price-value"><?= h($minPrice) ?></span></label>
                                    <input type="range" class="form-range" id="min-price" min="<?= h($minPrice) ?>" max="<?= h($maxPrice) ?>" value="<?= h($minPrice) ?>" oninput="document.getElementById('min-price-value').textContent = this.value">
                                </div>
                                <div class="col-6">
                                    <label for="max-price" class="form-label small">Max: $<span id="max-price-value"><?= h($maxPrice) ?></span></label>
                                    <input type="range" class="form-range" id="max-price" min="<?= h($minPrice) ?>" max="<?= h($maxPrice) ?>" value="<?= h($maxPrice) ?>" oninput="document.getElementById('max-price-value').textContent = this.value">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="max-duration" class="form-label">Max Duration: <span id="duration-value"><?= h(floor($maxDuration / 60)) ?>h <?= h($maxDuration % 60) ?>m</span></label>
                            <input type="range" class="form-range" id="max-duration" min="<?= h($minDuration) ?>" max="<?= h($maxDuration) ?>" value="<?= h($maxDuration) ?>" oninput="const m = this.value; document.getElementById('duration-value').textContent = Math.floor(m/60) + 'h ' + (m%60) + 'm'">
                        </div>
                    </div>
                </div>
            </aside>

            <div class="col-lg-9">
                <?php if (!empty($invalidMessage)): ?>
                    <div class="alert alert-danger"><?= h($invalidMessage) ?></div>
                <?php endif; ?>
                <div class="card result-summary shadow-sm mb-4">
                    <div class="card-body">
                        <p class="mb-1"><strong>Route:</strong> <?= h($from_label ?? $from) ?> → <?= h($to_label ?? $to) ?></p>
                        <p class="mb-1"><strong>Depart:</strong> <?= h($departure_date ?: 'Any date') ?></p>
                        <p class="mb-1"><strong>Return:</strong> <?= h($return_date ?: 'Any date') ?></p>
                        <p class="mb-1"><strong>Passengers:</strong> <?= h($passengers ?: 1) ?></p>
                        <p class="mb-0"><strong>Cabin:</strong> <?= h($seat_type ? ucwords(strtolower(str_replace('_', ' ', $seat_type))) : 'Any class') ?></p>
                    </div>
                </div>

                <?php if ($step !== 'departure' && (!empty($selectedOutboundFlight) || !empty($selectedReturnFlight))): ?>
                    <div class="card mb-4 bg-light">
                        <div class="card-body">
                            <h5 class="card-title">Selected itinerary</h5>
                            <?php if (!empty($selectedOutboundFlight)): ?>
                                <div class="mb-3">
                                    <strong>Outbound:</strong>
                                    <?= h($selectedOutboundFlight->departure_airport->code) ?> → <?= h($selectedOutboundFlight->arrival_airport->code) ?>
                                    (<?= h($selectedOutboundFlight->departure_time->format('Y-m-d H:i')) ?>)
                                </div>
                            <?php endif; ?>
                            <?php if ($roundTrip && !empty($selectedReturnFlight)): ?>
                                <div>
                                    <strong>Return:</strong>
                                    <?= h($selectedReturnFlight->departure_airport->code) ?> → <?= h($selectedReturnFlight->arrival_airport->code) ?>
                                    (<?= h($selectedReturnFlight->departure_time->format('Y-m-d H:i')) ?>)
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($step !== 'return'): ?>
                    <div class="flight-results-section mb-5">
                    <?php if ($outboundFlights->isEmpty()): ?>
                        <div class="alert alert-warning">No outbound flights found for this route with the selected filters.</div>
                    <?php else: ?>
                        <div class="flight-results-list">
                            <?php foreach ($outboundFlights as $flight): ?>
                                <?php 
                                $isSelected = (string)$selectedOutboundId === (string)$flight->id;
                                $duration = $flight->arrival_time->diff($flight->departure_time);
                                $durationMinutes = $duration->h * 60 + $duration->i;
                                ?>
                                <article class="card flight-results-card shadow-sm mb-4 <?= $isSelected ? 'border-primary' : '' ?>" data-airline="<?= h($flight->airline->name) ?>" data-price="<?= h($flight->price) ?>" data-duration="<?= h($durationMinutes) ?>">
                                    <div class="card-body d-flex flex-column flex-lg-row gap-4 align-items-start">
                                        <div class="flight-card-main flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <span class="badge bg-secondary"><?= h($flight->airline->name ?? 'Unknown Airline') ?></span>
                                                </div>
                                                <div class="text-end">
                                                    <span class="text-muted">$<?= h(number_format($flight->price, 0)) ?> per passenger</span>
                                                </div>
                                            </div>
                                            <h5 class="card-title mb-1">
                                                <?= h($flight->departure_airport->code ?? '') ?> → <?= h($flight->arrival_airport->code ?? '') ?>
                                            </h5>
                                            <p class="card-text mb-2 text-muted">
                                                <?= h($flight->departure_airport->city ?? '') ?> to <?= h($flight->arrival_airport->city ?? '') ?>
                                            </p>
                                            <div class="row text-small">
                                                <div class="col-6">
                                                    <div class="text-muted">Depart</div>
                                                    <div><?= h($flight->departure_time->format('Y-m-d H:i')) ?></div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="text-muted">Arrive</div>
                                                    <div><?= h($flight->arrival_time->format('Y-m-d H:i')) ?></div>
                                                </div>
                                            </div>
                                            <div class="mt-3">
                                                <span class="fw-semibold">Total for <?= h($passengers ?: 1) ?> passenger<?= ((int)$passengers === 1 ? '' : 's') ?>:</span>
                                                $<?= h(number_format(((int)$passengers ?: 1) * (int)$flight->price, 0)) ?>
                                            </div>
                                        </div>
                                        <div class="flight-card-action d-flex align-items-end">
                                            <?php $selectQuery = $searchQueryParams;
                                            $selectQuery['selected_outbound'] = $flight->id;
                                            if (!empty($selectedReturnId)) {
                                                $selectQuery['selected_return'] = $selectedReturnId;
                                            }
                                            if ($roundTrip && $step === 'departure') {
                                                $selectQuery['step'] = 'return';
                                            }
                                            $selectUrl = $this->Url->build(['controller' => 'Flights', 'action' => $roundTrip ? 'results' : 'confirm', '?' => $selectQuery]);
                                            ?>
                                            <a class="btn <?= $isSelected ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= $selectUrl ?>">
                                                <?= $isSelected ? 'Selected outbound' : ($roundTrip ? ($step === 'departure' ? 'Select outbound' : 'Selected outbound') : 'Select outbound') ?>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <?php if ($roundTrip && $step === 'return'): ?>
                    <div class="flight-results-section mb-5">
                        <?php if ($returnFlights->isEmpty()): ?>
                            <div class="alert alert-warning">No return flights found for the requested date and route.</div>
                        <?php else: ?>
                            <div class="flight-results-list">
                                <?php foreach ($returnFlights as $flight): ?>
                                    <?php 
                                    $isSelected = (string)$selectedReturnId === (string)$flight->id;
                                    $duration = $flight->arrival_time->diff($flight->departure_time);
                                    $durationMinutes = $duration->h * 60 + $duration->i;
                                    ?>
                                    <article class="card flight-results-card shadow-sm mb-4 <?= $isSelected ? 'border-primary' : '' ?>" data-airline="<?= h($flight->airline->name) ?>" data-price="<?= h($flight->price) ?>" data-duration="<?= h($durationMinutes) ?>">
                                        <div class="card-body d-flex flex-column flex-lg-row gap-4 align-items-start">
                                            <div class="flight-card-main flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <div>
                                                        <span class="badge bg-secondary"><?= h($flight->airline->name ?? 'Unknown Airline') ?></span>
                                                    </div>
                                                    <div class="text-end">
                                                        <span class="text-muted">$<?= h(number_format($flight->price, 0)) ?> per passenger</span>
                                                    </div>
                                                </div>
                                                <h5 class="card-title mb-1">
                                                    <?= h($flight->departure_airport->code ?? '') ?> → <?= h($flight->arrival_airport->code ?? '') ?>
                                                </h5>
                                                <p class="card-text mb-2 text-muted">
                                                    <?= h($flight->departure_airport->city ?? '') ?> to <?= h($flight->arrival_airport->city ?? '') ?>
                                                </p>
                                                <div class="row text-small">
                                                    <div class="col-6">
                                                        <div class="text-muted">Depart</div>
                                                        <div><?= h($flight->departure_time->format('Y-m-d H:i')) ?></div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="text-muted">Arrive</div>
                                                        <div><?= h($flight->arrival_time->format('Y-m-d H:i')) ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flight-card-action d-flex align-items-end">
                                                <?php $selectQuery = $searchQueryParams;
                                                if (!empty($selectedOutboundId)) {
                                                    $selectQuery['selected_outbound'] = $selectedOutboundId;
                                                }
                                                $selectQuery['selected_return'] = $flight->id;
                                                ?>
                                                <a class="btn <?= $isSelected ? 'btn-primary' : 'btn-outline-primary' ?>" href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'confirm', '?' => $selectQuery]) ?>">
                                                    <?= $isSelected ? 'Selected return' : 'Select return' ?>
                                                </a>
                                            </div>
                                        </div>
                                    </article>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <hr class="my-5">

                <h2>Debug query</h2>
                <pre><?= h(json_encode($this->request->getQuery(), JSON_PRETTY_PRINT)) ?></pre>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const airlineFilter = document.getElementById('filter-airline');
        const minPriceFilter = document.getElementById('min-price');
        const maxPriceFilter = document.getElementById('max-price');
        const maxDurationFilter = document.getElementById('max-duration');
        const flightCards = document.querySelectorAll('.flight-results-card');

        function filterFlights() {
            const selectedAirline = airlineFilter.value;
            const minPrice = parseInt(minPriceFilter.value);
            const maxPrice = parseInt(maxPriceFilter.value);
            const maxDuration = parseInt(maxDurationFilter.value);

            flightCards.forEach(card => {
                const airline = card.dataset.airline;
                const price = parseInt(card.dataset.price);
                const duration = parseInt(card.dataset.duration);
                const show = (selectedAirline === '' || airline === selectedAirline) &&
                             price >= minPrice && price <= maxPrice &&
                             duration <= maxDuration;
                card.style.display = show ? '' : 'none';
            });
        }

        airlineFilter.addEventListener('change', filterFlights);
        minPriceFilter.addEventListener('input', filterFlights);
        maxPriceFilter.addEventListener('input', filterFlights);
        maxDurationFilter.addEventListener('input', filterFlights);
    });
    </script>
</section>
