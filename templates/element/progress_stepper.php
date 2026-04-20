<?php
/**
 * Progress Stepper Element
 *
 * @var \App\View\AppView $this
 * @var int $currentStep Current step number (1-4)
 * @var bool $roundTrip Whether this is a round trip
 * @var string $step Current step name ('departure', 'return', etc.)
 */

// Default values
$currentStep = $currentStep ?? 1;
$roundTrip = $roundTrip ?? true;
$step = $step ?? 'departure';

// Calculate current step number
if ($step === 'return') {
    $currentStep = 2;
} elseif (isset($currentStep)) {
    // Use provided currentStep
} else {
    $currentStep = 1;
}

// Define steps
$steps = [
    1 => ['label' => 'Depart', 'show' => true],
    2 => ['label' => 'Return', 'show' => $roundTrip],
    3 => ['label' => 'Review', 'show' => true],
    4 => ['label' => 'Information', 'show' => true],
    5 => ['label' => 'Confirm', 'show' => true],
];

// Filter out steps that shouldn't be shown
$visibleSteps = array_filter($steps, function($step) {
    return $step['show'];
});

// Renumber the steps for display
$displaySteps = [];
$stepNumber = 1;
foreach ($steps as $originalNumber => $stepData) {
    if ($stepData['show']) {
        $displaySteps[$stepNumber] = [
            'label' => $stepData['label'],
            'original' => $originalNumber
        ];
        $stepNumber++;
    }
}

$totalSteps = count($displaySteps);
?>

<div class="progress-stepper mb-5">
    <div class="progress-steps">
        <?php foreach ($displaySteps as $displayNum => $stepData): ?>
            <?php
            $isActive = $currentStep >= $stepData['original'];
            $isLast = $displayNum === $totalSteps;
            ?>
            <div class="progress-step <?= $isActive ? 'active' : '' ?>">
                <div class="step-circle"><?= $displayNum ?></div>
                <div class="step-label"><?= h($stepData['label']) ?></div>
            </div>
            <?php if (!$isLast): ?>
                <div class="progress-line <?= $isActive ? 'active' : '' ?>"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>