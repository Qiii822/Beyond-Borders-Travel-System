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
    <div class="flight-result-card">
        <div class="flight-result-top">
            <div>
                <strong><?= h($flight['airline']) ?></strong><br>
                <span><?= h($flight['from']) ?> → <?= h($flight['to']) ?></span><br>
                <span><?= h($flight['time']) ?></span>

            </div>

            <div class="flight-result-price">
                $<?= h($flight['price']) ?>
            </div>
        </div>

        <a href="#" class="primary-btn">Book Now</a>
    </div>
<?php endforeach; ?>
