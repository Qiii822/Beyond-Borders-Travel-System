<?php
/**
 * @var \App\View\AppView $this
 * @var string $from
 * @var string $to
 * @var string $departure_date
 * @var string $passengers
 * @var array $flights
 */
?>

<h1>Flight Results</h1>

<p>
    <?= h($from) ?> → <?= h($to) ?> |
    Date: <?= h($departure_date) ?> |
    Passengers: <?= h($passengers) ?>
</p>

<hr>

<?php foreach ($flights as $flight): ?>
    <div class="flight-result-card">
        <div class="flight-result-top">
            <div>
                <strong><?= h($flight['airline']) ?></strong><br>
                <span><?= h($flight['time']) ?></span>
            </div>

            <div class="flight-result-price">
                $<?= h($flight['price']) ?>
            </div>
        </div>

        <a href="#" class="primary-btn">Book Now</a>
    </div>
<?php endforeach; ?>
