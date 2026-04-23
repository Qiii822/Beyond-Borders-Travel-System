<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight $flight
 * @var array $airlineOptions
 * @var array $airportOptions
 * @var array $countryOptions
 */
?>
<div class="flights add content">
    <h3><?= __('Add Flight') ?></h3>

    <?= $this->Form->create($flight) ?>
    <fieldset>
        <legend><?= __('Flight Information') ?></legend>

        <?= $this->Form->control('airline_id', [
            'label'   => __('Airline'),
            'options' => $airlineOptions,
            'empty'   => __('-- Select Airline --'),
        ]) ?>

        <div class="input-group">
            <?= $this->Form->control('departure_country_id', [
                'label'   => __('Departure Country'),
                'type'    => 'select',
                'options' => $countryOptions,
                'empty'   => __('-- Select Country --'),
                'id'      => 'departure-country',
                'value'   => '',
            ]) ?>

            <?= $this->Form->control('departure_airport_id', [
                'label'   => __('Departure Airport'),
                'options' => $airportOptions,
                'empty'   => __('-- Select Airport --'),
                'id'      => 'departure-airport',
            ]) ?>
        </div>

        <div class="input-group">
            <?= $this->Form->control('arrival_country_id', [
                'label'   => __('Arrival Country'),
                'type'    => 'select',
                'options' => $countryOptions,
                'empty'   => __('-- Select Country --'),
                'id'      => 'arrival-country',
                'value'   => '',
            ]) ?>

            <?= $this->Form->control('arrival_airport_id', [
                'label'   => __('Arrival Airport'),
                'options' => $airportOptions,
                'empty'   => __('-- Select Airport --'),
                'id'      => 'arrival-airport',
            ]) ?>
        </div>

        <?= $this->Form->control('departure_time', [
            'label' => __('Departure Time'),
            'type'  => 'datetime-local',
        ]) ?>

        <?= $this->Form->control('arrival_time', [
            'label' => __('Arrival Time'),
            'type'  => 'datetime-local',
        ]) ?>

        <?= $this->Form->control('price', [
            'label' => __('Price (USD)'),
            'type'  => 'number',
            'min'   => 0,
            'step'  => '0.01',
        ]) ?>
    </fieldset>

    <div class="actions">
        <?= $this->Form->button(__('Add Flight'), ['class' => 'button']) ?>
        <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
    </div>
    <?= $this->Form->end() ?>
</div>

<script>
// Airport data passed from PHP for client-side filtering
const airportsByCountry = <?= json_encode($this->get('airportsByCountry') ?? []) ?>;

function filterAirports(countrySelectId, airportSelectId) {
    const countryEl  = document.getElementById(countrySelectId);
    const airportEl  = document.getElementById(airportSelectId);

    countryEl.addEventListener('change', function () {
        const countryId = this.value;
        const options   = airportsByCountry[countryId] ?? [];

        // Reset airport dropdown
        airportEl.innerHTML = '<option value=""><?= __('-- Select Airport --') ?></option>';

        options.forEach(a => {
            const opt = document.createElement('option');
            opt.value       = a.id;
            opt.textContent = a.label;
            airportEl.appendChild(opt);
        });
    });
}

filterAirports('departure-country', 'departure-airport');
filterAirports('arrival-country',   'arrival-airport');
</script>