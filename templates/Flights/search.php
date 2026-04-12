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
    <div style="padding: 1rem; border: 1px solid #ddd; margin-bottom: 1rem; border-radius: 10px;">
        <strong><?= h($flight['airline']) ?></strong><br>
        <?= h($flight['from']) ?> → <?= h($flight['to']) ?><br>
        <?= h($flight['time']) ?><br>
        <span>$<?= h($flight['price']) ?></span><br><br>

        <a href="#" class="button">Book Now</a>
    </div>
<?php endforeach; ?>
