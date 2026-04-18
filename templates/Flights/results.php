<section class="flight-search-results py-4">
    <div class="container">
        <h1 class="mb-4">Flight Search Results</h1>

        <?= $this->Form->create(null, [
            'type' => 'get',
            'url' => ['controller' => 'Flights', 'action' => 'results'],
            'class' => 'row g-4'
        ]) ?>
            <aside class="col-lg-3">
                <div class="card filter-panel shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Filters</h5>

                        <div class="mb-3">
                            <label for="origin" class="form-label">From</label>
                            <input
                                type="text"
                                id="origin"
                                name="from_label"
                                class="form-control airport-autocomplete"
                                placeholder="Search departure airport"
                                list="from-options"
                                data-airport-autocomplete="true"
                                data-suggestions-url="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'airportSuggestions']) ?>"
                                data-hidden-input="from"
                                data-datalist="from-options"
                                autocomplete="off"
                                value="<?= h($from_label ?? '') ?>"
                            >
                            <input type="hidden" name="from" id="from" value="<?= h($from ?? '') ?>">
                            <datalist id="from-options"></datalist>
                        </div>

                        <div class="mb-3">
                            <label for="depart" class="form-label">To</label>
                            <input
                                type="text"
                                id="depart"
                                name="to_label"
                                class="form-control airport-autocomplete"
                                placeholder="Search arrival airport"
                                list="to-options"
                                data-airport-autocomplete="true"
                                data-suggestions-url="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'airportSuggestions']) ?>"
                                data-hidden-input="to"
                                data-datalist="to-options"
                                autocomplete="off"
                                value="<?= h($to_label ?? '') ?>"
                            >
                            <input type="hidden" name="to" id="to" value="<?= h($to ?? '') ?>">
                            <datalist id="to-options"></datalist>
                        </div>

                        <div class="mb-3">
                            <label for="airline-id" class="form-label">Airline</label>
                            <?= $this->Form->control('airline_id', [
                                'options' => $airlineOptions ?? [],
                                'empty' => 'All airlines',
                                'id' => 'airline-id',
                                'class' => 'form-select',
                                'value' => $airline_id ?? '',
                                'label' => false,
                            ]) ?>
                        </div>

                        <input type="hidden" name="seat_type" value="<?= h($seat_type ?? '') ?>">
                        <input type="hidden" name="passengers" value="<?= h($passengers ?: 1) ?>">

                        <div class="mb-4">
                            <label for="max-price" class="form-label">Max price: $<span id="price-value"><?= h($max_price ?: $priceScale) ?></span></label>
                            <input
                                type="range"
                                class="form-range"
                                id="max-price"
                                name="max_price"
                                min="0"
                                max="<?= h($priceScale) ?>"
                                value="<?= h($max_price ?: $priceScale) ?>"
                                data-price-output="#price-value"
                            >
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Update search</button>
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

                <?php if ($flights->isEmpty()): ?>
                    <div class="alert alert-warning">No flights found for this route with the selected filters.</div>
                <?php else: ?>
                    <div class="flight-results-list">
                        <?php foreach ($flights as $flight): ?>
                            <article class="card flight-results-card shadow-sm mb-4">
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
                                            <span class="fw-semibold">Cabin class:</span> <?= h($seat_type ? ucwords(strtolower(str_replace('_', ' ', $seat_type))) : 'Any') ?>
                                        </div>
                                        <div class="mt-2">
                                            <span class="fw-semibold">Total for <?= h($passengers ?: 1) ?> passenger<?= ((int)$passengers === 1 ? '' : 's') ?>:</span>
                                            $<?= h(number_format(((int)$passengers ?: 1) * (int)$flight->price, 0)) ?>
                                        </div>
                                    </div>
                                    <div class="flight-card-action d-flex align-items-end">
                                        <a class="btn btn-outline-primary" href="#">Book Now</a>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <hr class="my-5">

                <h2>Debug query</h2>
                <pre><?= h(json_encode($this->request->getQuery(), JSON_PRETTY_PRINT)) ?></pre>
            </div>
        <?= $this->Form->end() ?>
    </div>
</section>
