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

<!-- Hero Section -->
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

                <!-- Left: hero text, outside the card -->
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
                                <label for="depart" class="d-inline-flex">To</label>
                                <input
                                    type="text"
                                    id="depart"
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
                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label class="d-inline-flex">Trip Type</label>
                                <div class="d-flex">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="trip_type" id="return-trip" value="return" <?= ($query['trip_type'] ?? 'return') === 'return' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="return-trip">Return Trip</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="trip_type" id="one-way" value="one-way" <?= ($query['trip_type'] ?? 'return') === 'one-way' ? 'checked' : '' ?>>
                                        <label class="form-check-label" for="one-way">One-Way</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="departure-date" class=" d-inline-flex">Depart</label>
                                <input type="date" class="form-control" id="departure-date" name="depart"
                                       onkeydown="return false" onclick="this.showPicker()" value="<?= h($query['depart'] ?? '') ?>">
                            </div>
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="return-date" class="d-inline-flex">Return</label>
                                <input type="date" placeholder="One way" value="<?= h($query['return-date'] ?? '') ?>"
                                       onChange="this.setAttribute('value', this.value)" class="form-control" id="return-date"
                                       name="return-date" onclick="this.showPicker()">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-3 align-items-start flex-column">
                                <label for="adults" class="d-inline-flex col-auto">Adults <span class="sublabel"> 12+
                                </span></label>
                                <select class="form-select" id="adults" name="passengers"
                                        onchange="javascript: dynamicDropDown(this.options[this.selectedIndex].value);">
                                    <option value="1" <?= ($query['passengers'] ?? '1') === '1' ? 'selected' : '' ?>>1</option>
                                    <option value="2" <?= ($query['passengers'] ?? '1') === '2' ? 'selected' : '' ?>>2</option>
                                    <option value="3" <?= ($query['passengers'] ?? '1') === '3' ? 'selected' : '' ?>>3</option>
                                    <option value="4" <?= ($query['passengers'] ?? '1') === '4' ? 'selected' : '' ?>>4</option>
                                    <option value="5" <?= ($query['passengers'] ?? '1') === '5' ? 'selected' : '' ?>>5</option>
                                    <option value="6" <?= ($query['passengers'] ?? '1') === '6' ? 'selected' : '' ?>>6</option>
                                    <option value="7" <?= ($query['passengers'] ?? '1') === '7' ? 'selected' : '' ?>>7</option>
                                    <option value="8" <?= ($query['passengers'] ?? '1') === '8' ? 'selected' : '' ?>>8</option>
                                    <option value="9" <?= ($query['passengers'] ?? '1') === '9' ? 'selected' : '' ?>>9</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-3 align-items-start flex-column">
                                <label for="children" class="d-inline-flex col-auto">Children <span class="sublabel"> 2-11
                                </span></label>
                                <select class="form-select" id="children">
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                </select>
                            </div>
                            <div class="form-group col-lg-3 align-items-start flex-column">
                                <label for="infants" class="d-inline-flex col-auto">Infants <span class="sublabel"> less than
                                    2</span></label>
                                <select class="form-select" id="infants">
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-lg-6 align-items-start flex-column">
                                <label for="cabin" class="d-inline-flex">Cabin</label>
                                <select class="form-select" id="cabin" name="seat_type">
                                    <option value="ECONOMY" <?= ($query['seat_type'] ?? 'ECONOMY') === 'ECONOMY' ? 'selected' : '' ?>>Economy</option>
                                    <option value="PREMIUM_ECONOMY" <?= ($query['seat_type'] ?? 'ECONOMY') === 'PREMIUM_ECONOMY' ? 'selected' : '' ?>>Premium Economy</option>
                                    <option value="BUSINESS" <?= ($query['seat_type'] ?? 'ECONOMY') === 'BUSINESS' ? 'selected' : '' ?>>Business</option>
                                    <option value="FIRST" <?= ($query['seat_type'] ?? 'ECONOMY') === 'FIRST' ? 'selected' : '' ?>>First</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="text-left col-auto">
                                <button type="submit" class="btn btn-primary">Search flights</button>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>

            </div><!-- /.row -->
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const returnTripRadio = document.getElementById('return-trip');
    const oneWayRadio = document.getElementById('one-way');
    const returnDateInput = document.getElementById('return-date');
    const returnLabel = returnDateInput.previousElementSibling;

    function toggleReturnDate() {
        if (oneWayRadio.checked) {
            returnDateInput.disabled = true;
            returnDateInput.style.opacity = '0.5';
            returnLabel.style.opacity = '0.5';
            returnDateInput.value = '';
        } else {
            returnDateInput.disabled = false;
            returnDateInput.style.opacity = '1';
            returnLabel.style.opacity = '1';
        }
    }

    returnTripRadio.addEventListener('change', toggleReturnDate);
    oneWayRadio.addEventListener('change', toggleReturnDate);

    // Initial check
    toggleReturnDate();
});
</script>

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