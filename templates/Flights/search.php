<?php
/**
 * @var \App\View\AppView $this
 * @var string $from
 * @var string $to
 * @var string $from_label
 * @var string $to_label
 * @var string $departure_date
 * @var string $return_date
 * @var string $trip_type
 * @var int $passengers
 * @var string $seat_type
 * @var string $airline_id
 * @var string $max_price
 * @var string $invalidMessage
 */
?>

<?php $this->start('hero'); ?>
<section id="hero-flights" class="position-relative overflow-hidden" style="background-image: url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1600&q=80'); background-size: cover; background-position: center; min-height: clamp(42rem, 88vh, 56rem);">
    <div id="flight-search" class="hero-search-overlay">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <p class="eyebrow">Search flights</p>
                    <h1 class="hero-title">Find flights at the best prices</h1>
                    <p class="hero-subtitle">Search return and one-way flights, compare fares, and book with confidence — your next trip starts here.</p>
                </div>

                <div class="col-lg-7">
                    <div class="hero-card w-100 p-4">
                        <?= $this->Flash->render() ?>

                        <?= $this->Form->create(null, [
                            'type' => 'get',
                            'url' => ['controller' => 'Flights', 'action' => 'search']
                        ]) ?>

                        <input type="hidden" name="trip_type" id="trip_type_hidden" value="<?= h($trip_type ?? 'return') ?>">
                        <input type="hidden" name="passengers" id="passengers_hidden" value="<?= h($passengers ?? '1') ?>">
                        <input type="hidden" name="children" id="children_hidden" value="0">
                        <input type="hidden" name="infants" id="infants_hidden" value="0">
                        <input type="hidden" name="seat_type" id="seat_type_hidden" value="<?= h($seat_type ?? 'ECONOMY') ?>">
                        <input type="hidden" name="submitted" value="1">

                        <div class="row mb-3">
                            <div class="col-auto d-flex gap-2 flex-wrap">
                                <div class="fs-dropdown" id="dd-trip">
                                    <button type="button" class="fs-dropdown-btn" id="dd-trip-btn" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path fill-rule="evenodd" d="M1 11.5a.5.5 0 0 0 .5.5h11.793l-3.147 3.146a.5.5 0 0 0 .708.708l4-4a.5.5 0 0 0 0-.708l-4-4a.5.5 0 0 0-.708.708L13.293 11H1.5a.5.5 0 0 0-.5.5zm14-7a.5.5 0 0 1-.5.5H2.707l3.147 3.146a.5.5 0 1 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L2.707 4H14.5a.5.5 0 0 1 .5.5z"/></svg>
                                        <span id="dd-trip-label">Round trip</span>
                                        <svg class="fs-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>
                                    </button>
                                    <ul class="fs-dropdown-panel" role="listbox" aria-label="Trip type">
                                        <li class="fs-dropdown-item fs-selected" data-value="return" role="option" aria-selected="true">Round trip</li>
                                        <li class="fs-dropdown-item" data-value="one-way" role="option" aria-selected="false">One way</li>
                                    </ul>
                                </div>

                                <div class="fs-dropdown" id="dd-pax">
                                    <button type="button" class="fs-dropdown-btn" id="dd-pax-btn" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
                                        <span id="dd-pax-label">1 passenger</span>
                                        <svg class="fs-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>
                                    </button>
                                    <div class="fs-dropdown-panel fs-pax-panel" id="dd-pax-panel">
                                        <div class="fs-pax-row">
                                            <div><div class="fs-pax-label">Adults</div></div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="adults" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-adults"><?= h($passengers ?? '1') ?></span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="adults" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="fs-pax-row">
                                            <div><div class="fs-pax-label">Children</div><div class="fs-pax-sublabel">Aged 2–11</div></div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="children" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-children">0</span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="children" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="fs-pax-row">
                                            <div><div class="fs-pax-label">Infants</div><div class="fs-pax-sublabel">Under 2</div></div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="infants" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-infants">0</span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="infants" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="fs-pax-actions">
                                            <button type="button" class="fs-pax-done" id="dd-pax-done">Done</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="fs-dropdown" id="dd-cabin">
                                    <button type="button" class="fs-dropdown-btn" id="dd-cabin-btn" aria-haspopup="true" aria-expanded="false">
                                        <span id="dd-cabin-label">Economy</span>
                                        <svg class="fs-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>
                                    </button>
                                    <ul class="fs-dropdown-panel" role="listbox" aria-label="Cabin class">
                                        <li class="fs-dropdown-item fs-selected" data-value="ECONOMY" role="option" aria-selected="true">Economy</li>
                                        <li class="fs-dropdown-item" data-value="PREMIUM_ECONOMY" role="option" aria-selected="false">Premium economy</li>
                                        <li class="fs-dropdown-item" data-value="BUSINESS" role="option" aria-selected="false">Business</li>
                                        <li class="fs-dropdown-item" data-value="FIRST" role="option" aria-selected="false">First</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="origin" class="d-inline-flex">From</label>
                                <input
                                    type="text"
                                    id="origin"
                                    name="from_label"
                                    class="form-control airport-autocomplete"
                                    placeholder="City, airport, or code"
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
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="to_label_input" class="d-inline-flex">To</label>
                                <input
                                    type="text"
                                    id="to_label_input"
                                    name="to_label"
                                    class="form-control airport-autocomplete"
                                    placeholder="City, airport, or code"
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
                        </div>

                        <?php
                        $today = date('Y-m-d');
                        $maxDate = date('Y-m-d', strtotime('+4 years'));
                        ?>
                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="departure-date" class="d-inline-flex">Depart</label>
                                <input type="date"
                                    class="form-control"
                                    id="departure-date"
                                    name="depart"
                                    min="<?= $today ?>"
                                    max="<?= $maxDate ?>"
                                    onkeydown="return false"
                                    onclick="this.showPicker()"
                                    value="<?= h($departure_date ?? '') ?>">
                            </div>

                            <div class="form-group col-md align-items-start flex-column" id="return-date-group">
                                <label for="return-date" class="d-inline-flex">Return</label>
                                <input type="date"
                                    class="form-control"
                                    id="return-date"
                                    name="return-date"
                                    min="<?= $today ?>"
                                    max="<?= $maxDate ?>"
                                    onclick="this.showPicker()"
                                    value="<?= h($return_date ?? '') ?>">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="text-left col-auto">
                                <button type="submit" class="btn btn-primary">Search flights</button>
                            </div>
                        </div>

                        <?= $this->Form->end() ?>

                        <?php if (!empty($invalidMessage)): ?>
                        <div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
                            <strong>Search Error:</strong> <?= h($invalidMessage) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $this->end(); ?>

<section class="section-benefits" style="width: 100%; padding: 3rem 0;">
    <div class="container">
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">✓</div>
                <h3>Best prices</h3>
                <p>Competitive fares across all airlines and routes.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">★</div>
                <h3>Easy booking</h3>
                <p>Smooth search, comparison and payment in one flow.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">24/7</div>
                <h3>Support</h3>
                <p>Book confidently with round-the-clock assistance.</p>
            </div>
        </div>
    </div>
</section>

<style>
    .section-benefits {
        width: 100%;
        padding: 3rem 0;
        background: transparent;
    }

    .benefits-grid {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 2rem;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
    }

    .benefit-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        text-align: center;
        padding: 1.5rem;
    }

    /* Mobile fixes */
    @media (max-width: 768px) {
        #hero-flights,
        #hero-hotels {
            min-height: auto !important;
            padding: 6rem 0 3rem;
        }

        .hero-search-overlay {
            position: relative !important;
            padding: 0;
        }

        .hero-title {
            font-size: 1.8rem !important;
        }

        .hero-subtitle {
            font-size: 1rem !important;
        }

        .hero-card {
            margin-top: 1.5rem;
        }

        .benefits-grid {
            grid-template-columns: 1fr;
            padding: 0 1rem;
        }
    }
</style>
