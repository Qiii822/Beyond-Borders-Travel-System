<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 */
?>

<div class="pkg-page">

    <!-- ══ HERO ══════════════════════════════════════════════════════ -->
    <section class="pkg-hero">
        <div class="pkg-hero__inner">

            <div>
                <div class="pkg-topper">✈ Curated travel package</div>
                <h1><?= h($package->name) ?></h1>
                <p class="pkg-hero__subtitle"><?= h($package->description ?: 'A premium travel bundle with flights, hotel and extras packaged for your next getaway.') ?></p>

                <div class="pkg-hero__meta">
                    <div class="pkg-meta-item">
                        <span class="pkg-meta-label">Starting from</span>
                        <span class="pkg-meta-price">$<?= $this->Number->format($package->base_price, ['places' => 2]) ?></span>
                    </div>
                    <div class="pkg-meta-item">
                        <span class="pkg-meta-label">Package ID</span>
                        <span class="pkg-meta-id">#<?= h($package->id) ?></span>
                    </div>
                </div>

                <div class="pkg-hero__actions">
                    <?= $this->Html->link(
                        '✈ Book this package',
                        ['controller' => 'Bookings', 'action' => 'confirm', '?' => ['package_id' => $package->id]],
                        ['class' => 'pkg-btn-primary']
                    ) ?>
                    <?= $this->Html->link(
                        '← All packages',
                        ['controller' => 'Packages', 'action' => 'index'],
                        ['class' => 'pkg-btn-ghost']
                    ) ?>
                </div>
            </div>

            <div class="pkg-hero__image-card">
                <div class="pkg-image-placeholder">
                    <span>Photo coming soon</span>
                </div>
            </div>

        </div>

        <svg class="pkg-hero__wave" viewBox="0 0 1440 55" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
            <path d="M0 55 L0 28 Q360 0 720 28 Q1080 55 1440 18 L1440 55 Z" fill="#f5f7fa"/>
        </svg>
    </section>

    <!-- ══ QUICK-FACTS BAR ═══════════════════════════════════════════ -->
    <div class="pkg-facts">
        <div class="pkg-facts__inner">
            <div class="pkg-fact">
                <div class="pkg-fact__icon">✈️</div>
                <div>
                    <div class="pkg-fact__label">Flights</div>
                    <div class="pkg-fact__value">
                        <?= !empty($package->package_flights)
                            ? count($package->package_flights) . ' segment' . (count($package->package_flights) > 1 ? 's' : '')
                            : 'TBC' ?>
                    </div>
                </div>
            </div>
            <div class="pkg-fact">
                <div class="pkg-fact__icon">🏨</div>
                <div>
                    <div class="pkg-fact__label">Hotels</div>
                    <div class="pkg-fact__value">
                        <?= !empty($package->package_hotels)
                            ? count($package->package_hotels) . ' stay' . (count($package->package_hotels) > 1 ? 's' : '')
                            : 'TBC' ?>
                    </div>
                </div>
            </div>
            <div class="pkg-fact">
                <div class="pkg-fact__icon">🎁</div>
                <div>
                    <div class="pkg-fact__label">Extras</div>
                    <div class="pkg-fact__value">
                        <?= !empty($package->package_items)
                            ? count($package->package_items) . ' add-on' . (count($package->package_items) > 1 ? 's' : '')
                            : 'Optional' ?>
                    </div>
                </div>
            </div>
            <div class="pkg-fact">
                <div class="pkg-fact__icon">💰</div>
                <div>
                    <div class="pkg-fact__label">Price from</div>
                    <div class="pkg-fact__value">$<?= $this->Number->format($package->base_price, ['places' => 2]) ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ MAIN BODY ═════════════════════════════════════════════════ -->
    <div class="pkg-body">

        <!-- ── Left: content cards ──────────────────────────────── -->
        <div class="pkg-main">

            <!-- About -->
            <div class="pkg-card">
                <h2 class="pkg-card__heading">
                    <span class="pkg-card__icon">📋</span> About this package
                </h2>
                <p class="pkg-card__body"><?= h($package->description ?: 'This curated package brings together the best flights, accommodation and extras so you can focus on enjoying your trip.') ?></p>
            </div>

            <!-- Flights -->
            <div class="pkg-card">
                <h2 class="pkg-card__heading">
                    <span class="pkg-card__icon">✈️</span> Included flights
                </h2>
                <?php if (!empty($package->package_flights)): ?>
                    <ul class="pkg-list">
                        <?php foreach ($package->package_flights as $pf): ?>
                            <li class="pkg-list__item">
                                <div class="pkg-list__icon">✈</div>
                                <div class="pkg-list__body">
                                    <span class="pkg-list__name"><?= h($pf->flight?->airline->name ?? 'Flight') ?></span>
                                    <span class="pkg-list__detail">
                                        <?= h($pf->flight?->departure_airport?->code ?? '') ?>
                                        →
                                        <?= h($pf->flight?->arrival_airport?->code ?? '') ?>
                                    </span>
                                    <?php if (!empty($pf->flight?->departure_time)): ?>
                                        <span class="pkg-list__detail">
                                            <?= h($pf->flight->departure_time) ?> – <?= h($pf->flight->arrival_time) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span class="pkg-list__price">
                                    $<?= $this->Number->format($pf->flight?->price ?? 0, ['places' => 2]) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="pkg-empty">✈ Flight details will be added soon.</div>
                <?php endif; ?>
            </div>

            <!-- Hotels -->
            <div class="pkg-card">
                <h2 class="pkg-card__heading">
                    <span class="pkg-card__icon">🏨</span> Accommodation
                </h2>
                <?php if (!empty($package->package_hotels)): ?>
                    <ul class="pkg-list">
                        <?php foreach ($package->package_hotels as $ph): ?>
                            <li class="pkg-list__item">
                                <div class="pkg-list__icon">🏨</div>
                                <div class="pkg-list__body">
                                    <span class="pkg-list__name"><?= h($ph->hotel?->name ?? 'Hotel') ?></span>
                                    <?php if (!empty($ph->hotel?->city)): ?>
                                        <span class="pkg-list__detail"><?= h($ph->hotel->city) ?></span>
                                    <?php endif; ?>
                                    <span class="pkg-list__detail">
                                        <?= h($ph->nights) ?> night<?= $ph->nights !== 1 ? 's' : '' ?>
                                    </span>
                                </div>
                                <span class="pkg-list__price">
                                    $<?= $this->Number->format($ph->hotel?->price_per_night ?? 0, ['places' => 2]) ?>
                                    <small>/night</small>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="pkg-empty">🏨 Hotel details will be confirmed shortly.</div>
                <?php endif; ?>
            </div>

            <!-- Extras -->
            <div class="pkg-card">
                <h2 class="pkg-card__heading">
                    <span class="pkg-card__icon">🎁</span> Extras &amp; add-ons
                </h2>
                <?php if (!empty($package->package_items)): ?>
                    <ul class="pkg-list">
                        <?php foreach ($package->package_items as $pi): ?>
                            <li class="pkg-list__item">
                                <div class="pkg-list__icon">⭐</div>
                                <div class="pkg-list__body">
                                    <span class="pkg-list__name"><?= h($pi->item?->name ?? 'Extra') ?></span>
                                    <span class="pkg-list__detail">
                                        <?= h($pi->item?->category ?? 'Service') ?> · Qty: <?= h($pi->quantity) ?>
                                    </span>
                                </div>
                                <span class="pkg-list__price">
                                    $<?= $this->Number->format($pi->item?->price ?? 0, ['places' => 2]) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="pkg-empty">🎁 Optional extras such as transfers and lounge access are available at checkout.</div>
                <?php endif; ?>
            </div>

        </div><!-- /pkg-main -->

        <!-- ── Right: sticky booking box ────────────────────────── -->
        <aside class="pkg-sidebar">
            <div class="pkg-book-box">
                <div class="pkg-book-box__label">Total package price from</div>
                <div class="pkg-book-box__price">$<?= $this->Number->format($package->base_price, ['places' => 2]) ?></div>
                <div class="pkg-book-box__note">per person &mdash; taxes &amp; fees may apply</div>

                <?= $this->Html->link(
                    '✈ Book this package',
                    ['controller' => 'Bookings', 'action' => 'confirm', '?' => ['package_id' => $package->id]],
                    ['class' => 'pkg-btn-primary pkg-book-box__cta']
                ) ?>
                <?= $this->Html->link(
                    '← Back to all packages',
                    ['controller' => 'Packages', 'action' => 'index'],
                    ['class' => 'pkg-book-box__back']
                ) ?>

                <div class="pkg-book-box__divider"></div>

                <ul class="pkg-book-box__perks">
                    <li>Flights &amp; accommodation in one booking</li>
                    <li>No hidden fees at checkout</li>
                    <li>Flexible payment options</li>
                    <li>Dedicated support team</li>
                </ul>
            </div>
        </aside>

    </div><!-- /pkg-body -->

    <!-- ══ CTA STRIP ══════════════════════════════════════════════════ -->
    <section class="pkg-cta-strip">
        <div class="pkg-cta-strip__inner">
            <div>
                <h2>Ready to travel?</h2>
                <p>Secure your spot with a single booking flow &mdash; flights, hotel and extras all in one place.</p>
            </div>
            <?= $this->Html->link(
                '✈ Book this package',
                ['controller' => 'Bookings', 'action' => 'confirm', '?' => ['package_id' => $package->id]],
                ['class' => 'pkg-btn-primary']
            ) ?>
        </div>
    </section>

</div><!-- /pkg-page -->