<?php
/**
 * @var \App\View\AppView $this
 * @var string $to
 * @var array $flights
 */
?>

    <h1>Search Results</h1>

    <p>
        Destination: <?= h($to) ?>
    </p>

    <hr>

<?php foreach ($flights as $flight): ?>
    <div class="flight-card">
        <div class="flight-card__airline">
            <div class="flight-card__airline-name"><?= h($flight['airline']) ?></div>
        </div>
        <div class="flight-card__route">
            <div class="flight-card__endpoint">
                <div class="flight-card__time"><?= h(date('H:i', strtotime($flight['time']))) ?></div>
                <div class="flight-card__code"><?= h($flight['from']) ?></div>
            </div>
            <div class="flight-card__timeline">
                <div class="flight-card__line">
                    <div class="flight-card__dot"></div>
                    <div class="flight-card__dot"></div>
                </div>
                <div class="flight-card__stops">Direct</div>
            </div>
            <div class="flight-card__endpoint flight-card__endpoint--right">
                <div class="flight-card__time"><?= h(date('H:i', strtotime($flight['time']))) ?></div>
                <div class="flight-card__code"><?= h($flight['to']) ?></div>
            </div>
        </div>
        <div class="flight-card__action">
            <div class="flight-card__pricing">
                <div class="flight-card__price">$<?= h($flight['price']) ?></div>
                <div class="flight-card__per">per person</div>
            </div>
            <a href="#" class="flight-card__btn">Book Now</a>
        </div>
    </div>
<?php endforeach; ?>
