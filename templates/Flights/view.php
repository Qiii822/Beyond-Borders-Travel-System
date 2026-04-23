<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight $flight
 */
$deptTs  = $flight->departure_time;
$arrvTs  = $flight->arrival_time;
$durMins = ($deptTs && $arrvTs)
    ? (int)(($arrvTs->getTimestamp() - $deptTs->getTimestamp()) / 60)
    : null;
?>
<div class="flights view content">
    <h3><?= __('Flight Details') ?></h3>

    <div class="flight-summary-card">
        <div class="route-header">
            <span class="airport-code">
                <?= $flight->hasValue('departure_airport') ? h($flight->departure_airport->code) : '-' ?>
            </span>
            <span class="route-arrow">&#9992;</span>
            <span class="airport-code">
                <?= $flight->hasValue('arrival_airport') ? h($flight->arrival_airport->code) : '-' ?>
            </span>
        </div>
        <?php if ($durMins !== null): ?>
        <div class="duration-badge">
            <?= h(sprintf('%dh %02dm', intdiv($durMins, 60), $durMins % 60)) ?>
        </div>
        <?php endif ?>
    </div>

    <table class="view-table">
        <tr>
            <th><?= __('Flight ID') ?></th>
            <td><?= $this->Number->format($flight->id) ?></td>
        </tr>
        <tr>
            <th><?= __('Airline') ?></th>
            <td>
                <?= $flight->hasValue('airline')
                    ? $this->Html->link($flight->airline->name, ['controller' => 'Airlines', 'action' => 'view', $flight->airline->id])
                    : '-' ?>
            </td>
        </tr>
        <tr>
            <th><?= __('Departure Airport') ?></th>
            <td>
                <?php if ($flight->hasValue('departure_airport')): ?>
                    <?= $this->Html->link(
                        h($flight->departure_airport->name . ' (' . $flight->departure_airport->code . ') — ' . $flight->departure_airport->city),
                        ['controller' => 'Airports', 'action' => 'view', $flight->departure_airport->id]
                    ) ?>
                <?php else: ?>-<?php endif ?>
            </td>
        </tr>
        <tr>
            <th><?= __('Arrival Airport') ?></th>
            <td>
                <?php if ($flight->hasValue('arrival_airport')): ?>
                    <?= $this->Html->link(
                        h($flight->arrival_airport->name . ' (' . $flight->arrival_airport->code . ') — ' . $flight->arrival_airport->city),
                        ['controller' => 'Airports', 'action' => 'view', $flight->arrival_airport->id]
                    ) ?>
                <?php else: ?>-<?php endif ?>
            </td>
        </tr>
        <tr>
            <th><?= __('Departure Time') ?></th>
            <td><?= $deptTs ? h($deptTs->format('l, d F Y \a\t H:i')) : '-' ?></td>
        </tr>
        <tr>
            <th><?= __('Arrival Time') ?></th>
            <td><?= $arrvTs ? h($arrvTs->format('l, d F Y \a\t H:i')) : '-' ?></td>
        </tr>
        <?php if ($durMins !== null): ?>
        <tr>
            <th><?= __('Duration') ?></th>
            <td><?= h(sprintf('%dh %02dm', intdiv($durMins, 60), $durMins % 60)) ?></td>
        </tr>
        <?php endif ?>
        <tr>
            <th><?= __('Price') ?></th>
            <td><?= $this->Number->currency($flight->price, 'USD') ?></td>
        </tr>
    </table>

    <div class="actions">
        <?= $this->Html->link(__('Edit Flight'), ['action' => 'edit', $flight->id], ['class' => 'button']) ?>
        <?= $this->Form->postLink(
            __('Delete Flight'),
            ['action' => 'delete', $flight->id],
            [
                'class'   => 'button button-danger',
                'confirm' => __('Are you sure you want to delete flight #{0}?', $flight->id),
            ]
        ) ?>
        <?= $this->Html->link(__('Back to Flights'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
    </div>
</div>