<h1>Flight Results</h1>

<p>
    <?= h($from) ?> → <?= h($to) ?> |
    Date: <?= h($departure_date) ?> |
    Passengers: <?= h($passengers) ?>
</p>

<hr>

<?php foreach ($flights as $flight): ?>
    <div style="padding: 1rem; border: 1px solid #ddd; margin-bottom: 1rem; border-radius: 10px;">
        <strong><?= h($flight['airline']) ?></strong><br>
        <?= h($flight['time']) ?><br>
        <span>$<?= h($flight['price']) ?></span><br><br>

        <a href="#" class="button">Book Now</a>
    </div>
<?php endforeach; ?>
