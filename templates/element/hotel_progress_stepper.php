<?php
/**
 * Hotel Progress Stepper Element
 *
 * @var \App\View\AppView $this
 * @var int $currentStep Current step number (1-4)
 */

$currentStep = $currentStep ?? 1;
$totalSteps = 4;
$steps = [
    1 => 'Search Results',
    2 => 'Review Booking',
    3 => 'Guest Information',
    4 => 'Confirmation',
];
?>

<div class="progress-stepper mb-5">
    <div class="progress-steps">
        <?php foreach ($steps as $stepNum => $label): ?>
            <?php
            $isActive = $currentStep >= $stepNum;
            $isCompleted = $currentStep > $stepNum;
            $isLast = $stepNum === $totalSteps;
            ?>
            <div class="progress-step <?= $isActive ? 'active' : '' ?> <?= $isCompleted ? 'completed' : '' ?>">
                <div class="step-circle"><?= $isCompleted ? '✓' : $stepNum ?></div>
                <div class="step-label"><?= h($label) ?></div>
            </div>
            <?php if (!$isLast): ?>
                <div class="progress-line <?= $isActive ? 'active' : '' ?>"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>