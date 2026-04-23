<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight $flight
 * @var array $airlineOptions
 * @var array $airportOptions
 */
?>
<div class="flights edit content">
    <h3><?= __('Edit Flight') ?> <small>#<?= $flight->id ?></small></h3>

    <?= $this->Form->create($flight) ?>
    <fieldset>
        <legend><?= __('Flight Information') ?></legend>

        <?= $this->Form->control('airline_id', [
            'label'   => __('Airline'),
            'options' => $airlineOptions,
            'empty'   => __('-- Select Airline --'),
        ]) ?>

        <?= $this->Form->control('departure_airport_id', [
            'label'   => __('Departure Airport'),
            'options' => $airportOptions,
            'empty'   => __('-- Select Airport --'),
        ]) ?>

        <?= $this->Form->control('arrival_airport_id', [
            'label'   => __('Arrival Airport'),
            'options' => $airportOptions,
            'empty'   => __('-- Select Airport --'),
        ]) ?>

        <?= $this->Form->control('departure_time', [
            'label' => __('Departure Time'),
            'type'  => 'datetime-local',
            'value' => $flight->departure_time ? $flight->departure_time->format('Y-m-d\TH:i') : '',
        ]) ?>

        <?= $this->Form->control('arrival_time', [
            'label' => __('Arrival Time'),
            'type'  => 'datetime-local',
            'value' => $flight->arrival_time ? $flight->arrival_time->format('Y-m-d\TH:i') : '',
        ]) ?>

        <?= $this->Form->control('price', [
            'label' => __('Price (USD)'),
            'type'  => 'number',
            'min'   => 0,
            'step'  => '0.01',
        ]) ?>
    </fieldset>

    <div class="actions">
        <?= $this->Form->button(__('Save Changes'), ['class' => 'button']) ?>
        <?= $this->Html->link(__('Cancel'), ['action' => 'index', $flight->id], ['class' => 'button button-outline']) ?>
    </div>
    <?= $this->Form->end() ?>
</div>