<?php
/**
 * Home page view
 * @var \App\View\AppView $this
 */
?>

<!-- Hero / Search Section -->
<?php $this->start('hero'); ?>
<?php
$contentBlocks = \Cake\ORM\TableRegistry::getTableLocator()->get('ContentBlocks.ContentBlocks');
$heroTitleBlock = $contentBlocks->find()->where(['slug' => 'hero_title'])->first();
$heroSubtitleBlock = $contentBlocks->find()->where(['slug' => 'hero_subtitle'])->first();
$heroTitle = $heroTitleBlock->value ?? 'Your Next Journey Awaits';
$heroSubtitle = $heroSubtitleBlock->value ?? 'Discover premium flights and curated travel experiences for every itinerary.';
?>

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
                    <h1 class="hero-title"><?= h($heroTitle) ?></h1>
                    <p class="hero-subtitle"><?= h($heroSubtitle) ?></p>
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
                        <input type="hidden" name="submitted" value="1">
                        <input type="hidden" name="trip_type" id="trip_type_hidden" value="<?= h($query['trip_type'] ?? 'return') ?>">
                        <input type="hidden" name="passengers" id="passengers_hidden" value="<?= h($query['passengers'] ?? '1') ?>">
                        <input type="hidden" name="senior" id="senior_hidden" value="0">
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
                                                <div class="fs-pax-label">Senior</div>
                                                <div class="fs-pax-sublabel">Aged 65+</div>
                                            </div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="senior" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-senior">0</span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="senior" data-action="inc">+</button>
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
                                    value="<?= h($query['depart'] ?? '') ?>">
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


<!-- Curated Packages -->
<?php if (!empty($packages)): ?>
<section class="home-section home-section-alt">
    <div class="home-container">
        <div class="home-section-header">
            <span class="home-topper">✈ Curated Collections</span>
            <h2 class="home-section-title">Featured Travel Packages</h2>
            <p class="home-section-text">Explore our handpicked travel packages combining flights, accommodation, and extras all in one booking.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <?php foreach ($packages as $package): ?>
                <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.25s, box-shadow 0.25s; display: flex; flex-direction: column;">
                    <!-- Package Image -->
                    <div style="height: 200px; overflow: hidden; position: relative;">
                        <?php if (!empty($package->image_path)): ?>
                            <img src="<?= $this->Url->build('/' . h($package->image_path)) ?>"
                                 alt="<?= h($package->name) ?>"
                                 style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <div style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    display: flex; align-items: center; justify-content: center;
                    color: white; font-size: 3rem;">
                                ✈
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Package Content -->
                    <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                        <h3 style="margin: 0 0 0.5rem; color: #0B1F3B; font-size: 1.2rem; font-weight: 700;"><?= h($package->name) ?></h3>

                        <p style="color: #6b7280; font-size: 0.95rem; margin: 0 0 1rem; flex-grow: 1; line-height: 1.5;">
                            <?= h(mb_strimwidth($package->description ?: '', 0, 100, '...')) ?>
                        </p>

                        <!-- Package Highlights -->
                        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin: 1rem 0; padding: 1rem 0; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; font-size: 0.85rem;">
                            <div style="text-align: center;">
                                <div style="color: #667eea; font-weight: 700;"><?= count($package->package_flights ?? []) ?></div>
                                <div style="color: #9ca3af;">Flight<?= (count($package->package_flights ?? []) !== 1) ? 's' : '' ?></div>
                            </div>
                            <div style="text-align: center; border-left: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb;">
                                <div style="color: #667eea; font-weight: 700;"><?= count($package->package_hotels ?? []) ?></div>
                                <div style="color: #9ca3af;">Hotel<?= (count($package->package_hotels ?? []) !== 1) ? 's' : '' ?></div>
                            </div>
                            <div style="text-align: center;">
                                <div style="color: #667eea; font-weight: 700;"><?= count($package->package_items ?? []) ?></div>
                                <div style="color: #9ca3af;">Extra<?= (count($package->package_items ?? []) !== 1) ? 's' : '' ?></div>
                            </div>
                        </div>

                        <!-- Price and CTA -->
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                            <div>
                                <div style="color: #9ca3af; font-size: 0.85rem;">Starting from</div>
                                <div style="color: #0B1F3B; font-weight: 700; font-size: 1.3rem;">$<?= $this->Number->format($package->base_price, ['places' => 2]) ?></div>
                            </div>
                            <?= $this->Html->link(
                                'View',
                                ['controller' => 'Packages', 'action' => 'view', $package->id],
                                ['style' => 'background: #667eea; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: background 0.25s;']
                            ) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 2.5rem;">
            <?= $this->Html->link(
                'View All Packages →',
                ['controller' => 'Packages', 'action' => 'gallery'],
                ['style' => 'display: inline-block; background: white; color: #0B1F3B; border: 2px solid #667eea; padding: 12px 32px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.25s;']
            ) ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- How It Works -->
<section class="home-section">
    <div class="home-container">
        <div class="home-section-header">
            <span class="home-topper">Simple & Straightforward</span>
            <h2 class="home-section-title">How It Works</h2>
            <p class="home-section-text">
                Getting your next trip off the ground takes just a few steps. We handle the hard parts so you can focus on the exciting parts.
            </p>
        </div>
        <div class="how-it-works-grid">
            <div class="hiw-step">
                <div class="hiw-number">1</div>
                <h3>Search Flights</h3>
                <p>Enter your origin, destination, and travel dates above. Our search pulls live availability across a wide range of airlines and routes worldwide.</p>
            </div>
            <div class="hiw-step">
                <div class="hiw-number">2</div>
                <h3>Make Payment</h3>
                <p>Found something that looks right? Make a booking and one of our travel specialists will get back to you promptly.</p>
            </div>
            <div class="hiw-step">
                <div class="hiw-number">3</div>
                <h3>We Take Care of the Rest</h3>
                <p>Once you're happy to proceed, we manage the booking process on your behalf — no hold music, no back-and-forth with airlines, no stress.</p>
            </div>
        </div>
    </div>
</section>


<!-- Why Choose Us -->
<section class="home-section home-section-alt">
    <div class="home-container">
        <div class="home-section-header">
            <span class="home-topper">Why Beyond Borders</span>
            <h2 class="home-section-title">Travel with Confidence</h2>
            <p class="home-section-text">
                We're not just another flight aggregator. We're a dedicated travel agency that puts your experience first — from your first search to your safe return home.
            </p>
        </div>
        <div class="why-grid">
            <div class="why-card">
                <div class="why-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
                    </svg>
                </div>
                <h3>Expert Guidance</h3>
                <p>Our team knows travel. Whether it's visa requirements, layover times, or airline-specific quirks, we give you accurate, practical advice you can rely on.</p>
            </div>
            <div class="why-card">
                <div class="why-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm7.5-6.923c-.67.204-1.335.82-1.887 1.855A7.97 7.97 0 0 0 5.145 4H7.5V1.077zM4.09 4a9.267 9.267 0 0 1 .64-1.539 6.7 6.7 0 0 1 .597-.933A7.025 7.025 0 0 0 2.255 4H4.09zm-.582 3.5c.03-.877.138-1.718.312-2.5H1.674a6.958 6.958 0 0 0-.656 2.5h2.49zM4.847 5a12.5 12.5 0 0 0-.338 2.5H7.5V5H4.847zM8.5 5v2.5h2.99a12.495 12.495 0 0 0-.337-2.5H8.5zM4.51 8.5a12.5 12.5 0 0 0 .337 2.5H7.5V8.5H4.51zm3.99 0V11h2.653c.187-.765.306-1.608.338-2.5H8.5zM5.145 12c.138.386.295.744.468 1.068.552 1.035 1.218 1.65 1.887 1.855V12H5.145zm.182 2.472a6.696 6.696 0 0 1-.597-.933A9.268 9.268 0 0 1 4.09 12H2.255a7.024 7.024 0 0 0 3.072 2.472zM3.82 11a13.652 13.652 0 0 1-.312-2.5h-2.49c.062.89.291 1.733.656 2.5H3.82zm6.853 3.472A7.024 7.024 0 0 0 13.745 12H11.91a9.27 9.27 0 0 1-.64 1.539 6.688 6.688 0 0 1-.597.933zM8.5 12v2.923c.67-.204 1.335-.82 1.887-1.855.173-.324.33-.682.468-1.068H8.5zm3.68-1h2.146c.365-.767.594-1.61.656-2.5h-2.49a13.65 13.65 0 0 1-.312 2.5zm2.802-3.5a6.959 6.959 0 0 0-.656-2.5H12.18c.174.782.282 1.623.312 2.5h2.49zM11.27 2.461c.247.464.462.98.64 1.539h1.835a7.024 7.024 0 0 0-3.072-2.472c.218.284.418.598.597.933zM10.855 4a7.966 7.966 0 0 0-.468-1.068C9.835 1.897 9.17 1.282 8.5 1.077V4h2.355z"/>
                    </svg>
                </div>
                <h3>Global Reach</h3>
                <p>From short-haul hops to multi-continent itineraries, we work with airlines and routes across the globe. Wherever you want to go, we can help you get there.</p>
            </div>
            <div class="why-card">
                <div class="why-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2zm3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2z"/>
                    </svg>
                </div>
                <h3>Your Details, Safe</h3>
                <p>We treat your personal information with care. Enquiries are handled securely and your data is never shared with third parties without your consent.</p>
            </div>
            <div class="why-card">
                <div class="why-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H4.414a1 1 0 0 0-.707.293L.854 15.146A.5.5 0 0 1 0 14.793V2zm5 4a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm4 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0zm3 1a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/>
                    </svg>
                </div>
                <h3>Real People, Real Support</h3>
                <p>When you submit an enquiry, a real person responds. No bots, no automated runaround — just straightforward help from someone who knows what they're talking about.</p>
            </div>
            <div class="why-card">
                <div class="why-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                    </svg>
                </div>
                <h3>Tailored to You</h3>
                <p>Every traveller is different. We take the time to understand what you need and present options that actually make sense for your schedule, budget, and preferences.</p>
            </div>
            <div class="why-card">
                <div class="why-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/>
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/>
                    </svg>
                </div>
                <h3>Fast Turnaround</h3>
                <p>We know that flight availability moves quickly. That's why we prioritise responding to enquiries promptly, so you don't miss out on the fare you've been eyeing.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="home-section home-cta-section">
    <div class="home-container home-cta-inner">
        <h2>Not Sure Where to Start?</h2>
        <p>
            Reach out and we'll help you figure it out. Whether you have a destination in mind or just know you need a break,
            our team is happy to point you in the right direction.
        </p>
        <div class="home-cta-buttons">
            <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search']) ?>" class="primary-btn">Search Flights</a>
            <a href="<?= $this->Url->build('/contact') ?>" class="secondary-btn">Get in Touch</a>
        </div>
    </div>
</section>


<style>
/*  Shared section scaffolding ─ */
.home-section {
    padding: 4rem 0;
    width: 100%;
}

.home-section-alt {
    background: transparent;
    width: 100%;
    padding: 4rem 0;
}

.home-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
    width: 100%;
}

.home-section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.home-topper {
    display: inline-block;
    font-size: 0.8rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--color-navy-mid);
    margin-bottom: 0.75rem;
}

.home-section-title {
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--color-navy);
    margin: 0 0 1rem;
}

.home-section-text {
    font-size: 1.05rem;
    color: var(--color-muted);
    max-width: 620px;
    margin: 0 auto;
    line-height: 1.7;
}

/*  How It Works ─ */
.how-it-works-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 2rem;
}

.hiw-step {
    background: var(--color-white);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 2rem 1.75rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    box-shadow: var(--shadow-card);
}

.hiw-number {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--color-navy-light);
    color: var(--color-navy);
    font-size: 1.25rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.hiw-step h3 {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--color-navy);
    margin: 0;
}

.hiw-step p {
    font-size: 0.95rem;
    color: var(--color-muted);
    margin: 0;
    line-height: 1.65;
}

/*  Why Choose Us  */
.why-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
    gap: 1.5rem;
}

.why-card {
    background: var(--color-white);
    border: 1px solid var(--color-border);
    border-radius: 12px;
    padding: 2rem 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    box-shadow: var(--shadow-card);
    transition: transform 0.25s, box-shadow 0.25s;
}

.why-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-card-lg);
}

.why-icon {
    color: var(--color-navy-mid);
}

.why-card h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--color-navy);
    margin: 0;
}

.why-card p {
    font-size: 0.93rem;
    color: var(--color-muted);
    margin: 0;
    line-height: 1.65;
}

/*  CTA  */
.home-cta-section {
    background: linear-gradient(135deg, var(--color-navy-light) 0%, var(--color-surface) 100%);
    width: 100vw;
    margin-left: calc(-50vw + 50%);
    padding-left: calc(50vw - 50%);
    padding-right: calc(50vw - 50%);
    margin-bottom: 0;
}

.home-cta-inner {
    text-align: center;
}

.home-cta-inner h2 {
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--color-navy);
    margin: 0 0 1rem;
}

.home-cta-inner p {
    font-size: 1.05rem;
    color: var(--color-muted);
    max-width: 580px;
    margin: 0 auto 2rem;
    line-height: 1.7;
}

.home-cta-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
    justify-content: center;
}

.home-cta-buttons a {
    padding: 12px 28px;
    font-size: 1rem;
}

/* Hero background image */
#hero-2274 {
    position: relative;
    overflow: hidden;
    min-height: 100vh;
    display: flex;
    align-items: center;
}

#hero-2274 .cs-hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

#hero-2274 .cs-hero-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center top;
}

#hero-2274 .hero-search-overlay {
    position: relative;
    z-index: 1;
    width: 100%;
    padding: 6rem 0 4rem;
}

#hero-2274 .hero-title {
    font-size: clamp(2.5rem, 5vw, 4rem);
    font-weight: 800;
    color: #ffffff;
    line-height: 1.1;
    margin-bottom: 1rem;
    text-shadow: 0 2px 12px rgba(0,0,0,0.3);
}

#hero-2274 .hero-subtitle {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.9);
    line-height: 1.6;
    text-shadow: 0 1px 6px rgba(0,0,0,0.3);
    max-width: 420px;
}

#hero-2274 .card.custom-bg {
    background: rgba(255,255,255,0.97) !important;
    border-radius: 16px !important;
    border: none !important;
    box-shadow: 0 8px 40px rgba(0,0,0,0.18) !important;
}

@media (max-width: 991px) {
    #hero-2274 {
        min-height: 100vh;
        align-items: flex-start;
    }

    #hero-2274 .hero-search-overlay {
        padding: 7rem 1rem 3rem;
    }

    #hero-2274 .hero-title {
        font-size: 2.5rem !important;
    }

    #hero-2274 .hero-subtitle {
        font-size: 1rem !important;
        max-width: 100%;
    }
}
/*  Responsive ─ */
@media (max-width: 768px) {
    .home-section {
        padding: 3rem 1rem;
    }

    .home-section-title {
        font-size: 1.5rem;
    }

    .how-it-works-grid,
    .why-grid {
        grid-template-columns: 1fr;
    }

    .home-cta-buttons {
        flex-direction: column;
    }

    .home-cta-buttons a {
        width: 100%;
        text-align: center;
    }
}
</style>
