<?php
// Placeholder data
$destinations = [
    ['name' => 'Bali', 'country' => 'Indonesia', 'price' => 899],
    ['name' => 'Paris', 'country' => 'France', 'price' => 1199],
    ['name' => 'Tokyo', 'country' => 'Japan', 'price' => 1349],
    ['name' => 'New York', 'country' => 'USA', 'price' => 749],
    ['name' => 'Sydney', 'country' => 'Australia', 'price' => 1549],
    ['name' => 'Singapore', 'country' => 'Singapore', 'price' => 679],
];

$deals = [
    ['from' => 'Melbourne', 'to' => 'Bali', 'airline' => 'Garuda Indonesia', 'price' => 299, 'tag' => 'Best Value'],
    ['from' => 'Sydney', 'to' => 'Tokyo', 'airline' => 'Japan Airlines', 'price' => 649, 'tag' => 'Limited Seats'],
    ['from' => 'Brisbane', 'to' => 'Paris', 'airline' => 'Air France', 'price' => 999, 'tag' => 'Popular'],
];
?>

<!-- Hero / Search Section -->
<?php $this->start('hero'); ?>

<section id="hero-2274">
    <picture class="cs-hero-background">
        <source media="(max-width: 600px)" srcset="https://cdn.wallpapersafari.com/82/94/XOIWzN.jpg">
        <source media="(min-width: 601px)" srcset="https://cdn.wallpapersafari.com/82/94/XOIWzN.jpg">
        <img aria-hidden="true"
             decoding="async"
             src="https://cdn.wallpapersafari.com/82/94/XOIWzN.jpg"
             alt="Travel hero background"
             width="1920"
             height="1080">
    </picture>

    <div id="flight-search" class="hero-search-overlay">
        <div class="container">
            <div class="row align-items-center">

                <!-- Left: hero text -->
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <h1 class="hero-title">Your Next Journey Awaits</h1>
                    <p class="hero-subtitle">Discover premium flights and curated travel experiences for every itinerary.</p>
                </div>

                <!-- Right: search card -->
                <div class="col-lg-7">
                    <div class="card custom-bg w-100 p-4">
                        <?= $this->Flash->render('hero') ?>
                        <?= $this->Form->create(null, [
                            'type' => 'get',
                            'url' => ['controller' => 'Flights', 'action' => 'search']
                        ]) ?>

                        <!-- Hidden inputs for form submission -->
                        <input type="hidden" name="trip_type" id="trip_type_hidden" value="<?= h($query['trip_type'] ?? 'return') ?>">
                        <input type="hidden" name="passengers" id="passengers_hidden" value="<?= h($query['passengers'] ?? '1') ?>">
                        <input type="hidden" name="children" id="children_hidden" value="0">
                        <input type="hidden" name="infants" id="infants_hidden" value="0">
                        <input type="hidden" name="seat_type" id="seat_type_hidden" value="<?= h($query['seat_type'] ?? 'ECONOMY') ?>">

                        <!-- Row 1: Dropdown controls -->
                        <div class="row mb-3">
                            <div class="col-auto d-flex gap-2 flex-wrap">

                                <!-- Trip Type Dropdown -->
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

                                <!-- Passengers Dropdown -->
                                <div class="fs-dropdown" id="dd-pax">
                                    <button type="button" class="fs-dropdown-btn" id="dd-pax-btn" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
                                        <span id="dd-pax-label">1 passenger</span>
                                        <svg class="fs-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>
                                    </button>
                                    <div class="fs-dropdown-panel fs-pax-panel" id="dd-pax-panel">
                                        <div class="fs-pax-row">
                                            <div>
                                                <div class="fs-pax-label">Adults</div>
                                            </div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="adults" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-adults">1</span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="adults" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="fs-pax-row">
                                            <div>
                                                <div class="fs-pax-label">Children</div>
                                                <div class="fs-pax-sublabel">Aged 2–11</div>
                                            </div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="children" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-children">0</span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="children" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="fs-pax-row">
                                            <div>
                                                <div class="fs-pax-label">Infants</div>
                                                <div class="fs-pax-sublabel">Under 2</div>
                                            </div>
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

                                <!-- Cabin Dropdown -->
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

                        <!-- Row 2: From / To -->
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
                                    value="<?= h($query['from_label'] ?? '') ?>"
                                >
                                <input type="hidden" name="from" id="from" value="<?= h($query['from'] ?? '') ?>">
                                <datalist id="from-options"></datalist>
                            </div>
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="to" class="d-inline-flex">To</label>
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
                                    value="<?= h($query['to_label'] ?? '') ?>"
                                >
                                <input type="hidden" name="to" id="to" value="<?= h($query['to'] ?? '') ?>">
                                <datalist id="to-options"></datalist>
                            </div>
                        </div>

                        <!-- Row 3: Dates -->
                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="departure-date" class="d-inline-flex">Depart</label>
                                <input type="date" class="form-control" id="departure-date" name="depart"
                                       onkeydown="return false" onclick="this.showPicker()" value="<?= h($query['depart'] ?? '') ?>">
                            </div>
                            <div class="form-group col-md align-items-start flex-column" id="return-date-group">
                                <label for="return-date" class="d-inline-flex">Return</label>
                                <input type="date" class="form-control" id="return-date"
                                       name="return-date" onclick="this.showPicker()"
                                       value="<?= h($query['return-date'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Row 4: Submit -->
                        <div class="row mt-3">
                            <div class="text-left col-auto">
                                <button type="submit" class="btn btn-primary">Search flights</button>
                            </div>
                        </div>

                        <?= $this->Form->end() ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php $this->end(); ?>

<section id="services-342">
    <div class="cs-container">
        <div class="cs-content">
            <span class="cs-topper">Popular Destinations</span>
            <h2 class="cs-title">Where Travelers Are Booking Right Now</h2>
            <p class="cs-text">
                Explore some of our most loved routes and destination picks, curated to help you find your next trip faster.
            </p>
        </div>
        <ul class="cs-card-group">
        <?php foreach ($destinations as $dest): ?>
            <li class="cs-item">
                <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'results', '?' => ['from' => 'Melbourne', 'to' => $dest['name'], 'depart' => date('Y-m-d', strtotime('+30 days')), 'passengers' => 1]]) ?>" class="cs-link">
                    <picture class="cs-picture">
                        <source media="(max-width: 600px)" srcset="https://placehold.co/640x420?text=<?= urlencode($dest['name']) ?>">
                        <source media="(min-width: 601px)" srcset="https://placehold.co/900x540?text=<?= urlencode($dest['name']) ?>">
                        <img loading="lazy"
                             decoding="async"
                             src="https://placehold.co/900x540?text=<?= urlencode($dest['name']) ?>"
                             alt="<?= h($dest['name']) ?>"
                             width="413"
                             height="240"
                             aria-hidden="true">
                    </picture>
                    <h3 class="cs-h3"><?= h($dest['name']) ?>, <?= h($dest['country']) ?></h3>
                    <p class="cs-item-text">Popular fares currently starting from $<?= h($dest['price']) ?> one-way.</p>
                </a>
            </li>
        <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Deals Section -->
<section class="section section-alt">
    <h2 class="section-title">Hot Deals</h2>
    <div class="deals-grid">
        <?php foreach ($deals as $deal): ?>
            <div class="deal-card">
                <div class="deal-tag"><?= h($deal['tag']) ?></div>
                <div class="deal-route">
                    <span class="deal-city"><?= h($deal['from']) ?></span>
                    <span class="deal-arrow">→</span>
                    <span class="deal-city"><?= h($deal['to']) ?></span>
                </div>
                <p class="deal-airline"><?= h($deal['airline']) ?></p>
                <div class="deal-footer">
                    <span class="deal-price">$<?= h($deal['price']) ?></span>
                    <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search', '?' => ['from' => $deal['from'], 'to' => $deal['to']]]) ?>" class="button button-small">Book Now</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>