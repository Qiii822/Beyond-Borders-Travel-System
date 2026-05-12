<?php
/**
 * Unified Booking Progress Stepper
 *
 * Renders a progress bar that adapts to whichever journey the user is on:
 *   - Flight-only one-way : Select Flight → Review → Information → Done
 *   - Flight-only return  : Outbound → Return → Review → Information → Done
 *   - Hotel-only          : Select Hotel → Review → Information → Done
 *   - Flight + Hotel      : Select Flights → Select Hotel → Review → Information → Done
 *
 * @var \App\View\AppView $this
 * @var string  $currentStep  'review' | 'information' | 'confirmation'
 * @var bool    $hasFlight    Whether a flight selection is present
 * @var bool    $hasHotel     Whether a hotel selection is present
 * @var bool    $roundTrip    Whether the flight is a round trip
 */

$currentStep = $currentStep ?? 'review';
$hasFlight   = $hasFlight ?? false;
$hasHotel    = $hasHotel ?? false;
$roundTrip   = $roundTrip ?? false;

// Build the step list dynamically based on what is selected
$steps = [];

if ($hasFlight) {
    $steps[] = ['label' => 'Outbound', 'key' => 'outbound'];
    if ($roundTrip) {
        $steps[] = ['label' => 'Return', 'key' => 'return'];
    }
}

if ($hasHotel) {
    $steps[] = ['label' => $hasFlight ? 'Add Hotel' : 'Select Hotel', 'key' => 'hotel'];
}

$steps[] = ['label' => 'Review',      'key' => 'review'];
$steps[] = ['label' => 'Information', 'key' => 'information'];
$steps[] = ['label' => 'Done',        'key' => 'confirmation'];

// Map the current step name to an index (1-based) so we can highlight
$stepOrder = ['outbound', 'return', 'hotel', 'review', 'information', 'confirmation'];
$currentIdx = array_search($currentStep, $stepOrder, true);

// For each visible step, determine whether it is completed/active
$displaySteps = [];
$pos = 1;
foreach ($steps as $step) {
    $stepIdx = array_search($step['key'], $stepOrder, true);
    $displaySteps[] = [
        'num'       => $pos,
        'label'     => $step['label'],
        'active'    => $stepIdx <= $currentIdx,
        'completed' => $stepIdx < $currentIdx,
    ];
    $pos++;
}

$total = count($displaySteps);
?>

<div class="progress-stepper mb-5">
    <div class="progress-steps">
        <?php foreach ($displaySteps as $i => $step): ?>
            <div class="progress-step <?= $step['active'] ? 'active' : '' ?> <?= $step['completed'] ? 'completed' : '' ?>">
                <div class="step-circle">
                    <?= $step['completed'] ? '✓' : $step['num'] ?>
                </div>
                <div class="step-label"><?= h($step['label']) ?></div>
            </div>
            <?php if ($i < $total - 1): ?>
                <div class="progress-line <?= $step['active'] ? 'active' : '' ?>"></div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>