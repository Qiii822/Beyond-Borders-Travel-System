<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Hotel $hotel
 * @var string|null $checkIn
 * @var string|null $checkOut
 * @var int $guests
 */
?>
<section class="hotel-confirmation py-4">
    <div class="container">
        <?php
        $formatDate = function ($date): string {
            if (!$date) return '';
            try {
                return (new DateTimeImmutable($date))->format('l jS F Y');
            } catch (Throwable $e) {
                return $date;
            }
        };

        $nights = 0;
        $totalPrice = 0;
        if (!empty($checkIn) && !empty($checkOut)) {
            $checkInDt = new DateTime($checkIn);
            $checkOutDt = new DateTime($checkOut);
            $nights = $checkOutDt->diff($checkInDt)->days;
            $totalPrice = $hotel->price_per_night * $nights * $guests;
        }
        ?>

        <?= $this->element('hotel_progress_stepper', ['currentStep' => 2]) ?>

        <div class="page-step-header mb-4">
            <h1 class="flight-step-heading mb-1">Review Your Hotel Booking</h1>
            <p class="text-muted mb-0">Confirm your selection before providing guest information</p>
        </div>

        <!-- Hotel Details Card -->
        <div class="confirm-flights">
            <h2 class="flight-section-heading">Selected Hotel</h2>
            
            <article class="flight-card flight-card--confirm mb-4" style="display: grid; grid-template-columns: 1fr; gap: 1.5rem;">
                <div>
                    <h3 style="margin: 0 0 0.5rem; color: #0B1F3B; font-size: 1.5rem;">
                        <?= h($hotel->name) ?>
                    </h3>
                    <p style="margin: 0 0 1rem; color: #6b7280;">
                        <strong><?= h($hotel->city) ?></strong>, <?= $hotel->country ? h($hotel->country->country_name) : 'N/A' ?>
                    </p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 1.5rem; margin-bottom: 1rem;">
                        <div>
                            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Star Rating</div>
                            <div style="margin-top: 0.25rem; font-size: 1.25rem;">
                                <?php
                                    $rating = $hotel->star_rating ?: 0;
                                    echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) ?: '—';
                                ?>
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Check-in</div>
                            <div style="margin-top: 0.25rem;">
                                <?= $checkIn ? h($formatDate($checkIn)) : '—' ?>
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Check-out</div>
                            <div style="margin-top: 0.25rem;">
                                <?= $checkOut ? h($formatDate($checkOut)) : '—' ?>
                            </div>
                        </div>

                        <div>
                            <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Number of Guests</div>
                            <div style="margin-top: 0.25rem;">
                                <?= $guests ?> guest<?= $guests !== 1 ? 's' : '' ?>
                            </div>
                        </div>
                    </div>
                </div>
            </article>
        </div>

        <!-- Pricing Breakdown -->
        <div class="card mb-4 shadow-sm" style="border: none; background: #f9fafb;">
            <div class="card-body">
                <h5 style="margin: 0 0 1rem; color: #0B1F3B;">Pricing Breakdown</h5>
                
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e5e7eb;">
                    <span><?= $this->Number->currency($hotel->price_per_night, 'AUD') ?> × <?= $nights ?> night<?= $nights !== 1 ? 's' : '' ?></span>
                    <span><?= $this->Number->currency($hotel->price_per_night * $nights, 'AUD') ?></span>
                </div>

                <?php if ($guests > 1): ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e5e7eb;">
                    <span>for <?= $guests ?> guests</span>
                    <span>×<?= $guests ?></span>
                </div>
                <?php endif; ?>

                <div style="display: flex; justify-content: space-between; font-weight: 600; font-size: 1.25rem; color: #059669;">
                    <span>Total Estimated Cost</span>
                    <span><?= $this->Number->currency($totalPrice, 'AUD') ?></span>
                </div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="confirm-total">
            <div class="confirm-total__left">
                <span class="confirm-total__label"><?= $this->Number->currency($totalPrice, 'AUD') ?></span>
                <span class="confirm-total__sub"><?= $guests ?> guest<?= $guests !== 1 ? 's' : '' ?> · <?= $nights ?> night<?= $nights !== 1 ? 's' : '' ?> · <?= h($hotel->name) ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build(['action' => 'results']) ?>" class="confirm-total__btn">← Back to Search</a>
                    <a href="<?= $this->Url->build(['action' => 'information']) ?>" class="confirm-total__btn confirm-total__btn--primary">Continue to Information</a>
                </div>
            </div>
        </div>
    </div>
</section>
