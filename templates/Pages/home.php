

<?php
// Placeholder data
$destinations = [
    ['name' => 'Bali', 'country' => 'Indonesia', 'price' => 899],
    ['name' => 'Paris', 'country' => 'France', 'price' => 1199],
    ['name' => 'Tokyo', 'country' => 'Japan', 'price' => 1349],
    ['name' => 'New York', 'country' => 'USA', 'price' => 749],
    ['name' => 'Sydney', 'country' => 'Australia', 'price' => 1549],
];

$deals = [
    ['from' => 'Melbourne', 'to' => 'Bali', 'airline' => 'Garuda Indonesia', 'price' => 299, 'tag' => 'Best Value'],
    ['from' => 'Sydney', 'to' => 'Tokyo', 'airline' => 'Japan Airlines', 'price' => 649, 'tag' => 'Limited Seats'],
    ['from' => 'Brisbane', 'to' => 'Paris', 'airline' => 'Air France', 'price' => 999, 'tag' => 'Popular'],
];
?>

<!-- Hero / Search Section -->
<?php $this->start('hero'); ?>
<section class="hero">
    <div class="hero-content">
        <!-- Global Search -->
        <div class="global-search">
            <?= $this->Form->create(null, [
                'url' => ['controller' => 'Flights', 'action' => 'search'],
                'class' => 'search-form',
                'type' => 'get'
            ]) ?>
            <div class="search-row">
                <input type="text" name="to" placeholder="Search destinations, flights, hotels..." class="search-input" required />
                <button type="submit" class="button top-search-btn">Search</button>
            </div>
            <?= $this->Form->end() ?>
        </div>

        <!-- Booking Tabs -->
        <div class="booking-card">
            <div class="booking-tabs">
                <button class="tab-btn active" data-tab="flights">Flights</button>
                <button class="tab-btn" data-tab="hotels">Hotels</button>
                <button class="tab-btn" data-tab="packages">Flight + Hotel</button>
            </div>

            <!-- Flights Tab -->
            <div class="tab-panel active" id="tab-flights">
                <?= $this->Form->create(null, [
                    'url' => ['controller' => 'Flights', 'action' => 'results'],
                    'class' => 'booking-form',
                    'type' => 'get'
                ]) ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>From</label>
                        <input type="text" name="from" placeholder="City or airport" class="form-input" required />
                    </div>
                    <button type="button" class="swap-btn" title="Swap">⇄</button>
                    <div class="form-group">
                        <label>To</label>
                        <input type="text" name="to" placeholder="City or airport" class="form-input" required />
                    </div>
                    <div class="form-group">
                        <label>Depart</label>
                        <input type="date" name="depart" class="form-input" required />
                    </div>
                    <div class="form-group">
                        <label>Passengers</label>
                        <select name="passengers" class="form-input">
                            <option value="1">1 Adult</option>
                            <option value="2">2 Adults</option>
                            <option value="3">3 Adults</option>
                            <option value="4">4+ Adults</option>
                        </select>
                    </div>
                    <button type="submit" class="search-btn primary-btn">Search Flights</button>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- Hotels Tab -->
            <div class="tab-panel" id="tab-hotels">
                <?= $this->Form->create(null, ['url' => ['controller' => 'Hotels', 'action' => 'search'], 'class' => 'booking-form']) ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>Destination</label>
                        <input type="text" name="destination" placeholder="City, region or hotel" class="form-input" />
                    </div>
                    <div class="form-group">
                        <label>Check In</label>
                        <input type="date" name="check_in" class="form-input" />
                    </div>
                    <div class="form-group">
                        <label>Check Out</label>
                        <input type="date" name="check_out" class="form-input" />
                    </div>
                    <div class="form-group">
                        <label>Guests</label>
                        <select name="guests" class="form-input">
                            <option value="1">1 Guest</option>
                            <option value="2">2 Guests</option>
                            <option value="3">3 Guests</option>
                            <option value="4">4+ Guests</option>
                        </select>
                    </div>
                    <button type="submit" class="search-btn primary-btn">Search Hotels</button>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <!-- Flight + Hotel Tab -->
            <div class="tab-panel" id="tab-packages">
                <?= $this->Form->create(null, ['url' => ['controller' => 'Packages', 'action' => 'search'], 'class' => 'booking-form']) ?>
                <div class="form-row">
                    <div class="form-group">
                        <label>From</label>
                        <input type="text" name="from" placeholder="Departure city" class="form-input" />
                    </div>
                    <div class="form-group">
                        <label>To</label>
                        <input type="text" name="to" placeholder="Destination city" class="form-input" />
                    </div>
                    <div class="form-group">
                        <label>Depart</label>
                        <input type="date" name="depart" class="form-input" />
                    </div>
                    <div class="form-group">
                        <label>Return</label>
                        <input type="date" name="return" class="form-input" />
                    </div>
                    <button type="submit" class="search-btn primary-btn">Search Packages</button>                </div>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</section>
<?php $this->end(); ?>

<!-- Trending Destinations -->
<section class="section">
    <h2 class="section-title">Trending Destinations</h2>
    <div class="destinations-grid">
        <?php foreach ($destinations as $dest): ?>
            <div class="destination-card">
                <div class="destination-image">
                    <img src="https://placehold.co/1200x800" alt="<?= h($dest['name']) ?>" />
                </div>
                <div class="destination-info">
                    <h3><?= h($dest['name']) ?></h3>
                    <p><?= h($dest['country']) ?></p>
                    <span class="destination-price">From $<?= h($dest['price']) ?></span>
                </div>
            </div>
        <?php endforeach; ?>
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
</div>
<!-- Tab switching JS -->
<script>
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + this.dataset.tab).classList.add('active');
        });
    });

    document.querySelector('.swap-btn')?.addEventListener('click', function () {
        const from = document.querySelector('#tab-flights input[name="from"]');
        const to   = document.querySelector('#tab-flights input[name="to"]');
        [from.value, to.value] = [to.value, from.value];
    });
</script>
