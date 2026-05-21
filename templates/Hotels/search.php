<?php
/**
 * @var \App\View\AppView $this
 * @var array $countries
 * @var string|null $invalidMessage
 * @var string|null $countryId
 * @var string|null $city
 * @var string|null $checkIn
 * @var string|null $checkOut
 * @var string|null $minStar
 * @var string|null $maxPrice
 * @var int $guests
 */
?>

<?php $this->start('hero'); ?>
    <section id="hero-hotels" class="position-relative overflow-hidden" style="background-image: url('https://cdn.wallpapersafari.com/82/94/XOIWzN.jpg'); background-size: cover; background-position: center; min-height: clamp(42rem, 88vh, 56rem);">
        <div id="hotel-search" class="hero-search-overlay">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4 mb-lg-0">
                    <p class="eyebrow">Search hotels</p>
                    <h1 class="hero-title">Book your next stay with ease</h1>
                    <p class="hero-subtitle">Search top hotels worldwide, filter by location, rating, and price, then book the best deal for your trip.</p>
                </div>

                <div class="col-lg-7">
                    <div class="hero-card w-100 p-4">
                        <?= $this->Flash->render() ?>

                        <?= $this->Form->create(null, [
                            'type' => 'get',
                            'url' => ['action' => 'search']
                        ]) ?>

                        <input type="hidden" name="guests" id="guests_hidden" value="<?= h($guests ?? 1) ?>">

                        <div class="row mb-3">
                            <div class="col-auto d-flex gap-2 flex-wrap">
                                <div class="fs-dropdown" id="dd-guests">
                                    <button type="button" class="fs-dropdown-btn" id="dd-guests-btn" aria-haspopup="true" aria-expanded="false">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/></svg>
                                        <span id="dd-guests-label"><?= h($guests ?? 1) ?> <?= ($guests ?? 1) == 1 ? 'guest' : 'guests' ?></span>
                                        <svg class="fs-chevron" xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 16 16"><path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/></svg>
                                    </button>
                                    <div class="fs-dropdown-panel fs-pax-panel" id="dd-guests-panel">
                                        <div class="fs-pax-row">
                                            <div><div class="fs-pax-label">Guests</div></div>
                                            <div class="fs-stepper">
                                                <button type="button" class="fs-step-btn" data-target="guests" data-action="dec">−</button>
                                                <span class="fs-step-val" id="val-guests"><?= h($guests ?? 1) ?></span>
                                                <button type="button" class="fs-step-btn fs-step-btn--add" data-target="guests" data-action="inc">+</button>
                                            </div>
                                        </div>
                                        <div class="fs-pax-actions">
                                            <button type="button" class="fs-pax-done" id="dd-guests-done">Done</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="country_id" class="d-inline-flex">Country</label>
                                <?= $this->Form->control('country_id', [
                                    'type' => 'select',
                                    'options' => $countries,
                                    'empty' => '-- Any --',
                                    'id' => 'country_id',
                                    'class' => 'form-control',
                                    'label' => false,
                                    'value' => $countryId ?? ''
                                ]) ?>
                            </div>
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="city" class="d-inline-flex">City</label>
                                <?= $this->Form->control('city', [
                                    'type' => 'text',
                                    'id' => 'city',
                                    'class' => 'form-control',
                                    'placeholder' => 'Sydney, Melbourne...',
                                    'label' => false,
                                    'value' => $city ?? ''
                                ]) ?>
                            </div>
                        </div>

                        <?php
                        $today = date('Y-m-d');
                        $maxDate = date('Y-m-d', strtotime('+4 years'));
                        ?>
                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="check_in" class="d-inline-flex">Check-in</label>
                                <?= $this->Form->control('check_in', [
                                    'type' => 'date',
                                    'id' => 'check_in',
                                    'class' => 'form-control',
                                    'label' => false,
                                    'min' => $today,
                                    'max' => $maxDate,
                                    'onkeydown' => 'return false',
                                    'onclick' => 'this.showPicker()',
                                    'value' => $checkIn ?? ''
                                ]) ?>
                            </div>
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="check_out" class="d-inline-flex">Check-out</label>
                                <?= $this->Form->control('check_out', [
                                    'type' => 'date',
                                    'id' => 'check_out',
                                    'class' => 'form-control',
                                    'label' => false,
                                    'min' => $today,
                                    'max' => $maxDate,
                                    'onclick' => 'this.showPicker()',
                                    'value' => $checkOut ?? ''
                                ]) ?>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="min_star" class="d-inline-flex">Min Rating</label>
                                <?= $this->Form->control('min_star', [
                                    'type' => 'select',
                                    'options' => [
                                        1 => '★ 1+', 2 => '★★ 2+', 3 => '★★★ 3+', 4 => '★★★★ 4+', 5 => '★★★★★ 5'
                                    ],
                                    'empty' => '-- Any --',
                                    'id' => 'min_star',
                                    'class' => 'form-control',
                                    'label' => false,
                                    'value' => $minStar ?? ''
                                ]) ?>
                            </div>
                            <div class="form-group col-md align-items-start flex-column">
                                <label for="max_price" class="d-inline-flex">Max Price</label>
                                <?= $this->Form->control('max_price', [
                                    'type' => 'number',
                                    'min' => 0,
                                    'step' => '10',
                                    'id' => 'max_price',
                                    'class' => 'form-control',
                                    'placeholder' => 'AUD/night',
                                    'label' => false,
                                    'value' => $maxPrice ?? ''
                                ]) ?>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="text-left col-auto">
                                <button type="submit" class="btn btn-primary">Search Hotels</button>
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
                <h3>Best Prices</h3>
                <p>Lowest rates on quality hotels.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">★</div>
                <h3>Curated Selection</h3>
                <p>Hand-picked quality accommodations.</p>
            </div>
            <div class="benefit-card">
                <div class="benefit-icon">24/7</div>
                <h3>24/7 Support</h3>
                <p>Dedicated support team ready to help.</p>
            </div>
        </div>
    </div>
</section>

<?= $this->Html->script('hotel-search') ?>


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
