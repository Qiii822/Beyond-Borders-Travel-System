<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Flight> $flights
 * @var array $airlineOptions
 * @var array $airportOptions
 */
?>
<div class="flights index content">
    <?= $this->Html->link(__('New Flight'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Flights') ?></h3>

    <?= $this->Form->create(null, [
        'type' => 'get',
        'url' => ['action' => 'index'],
        'class' => 'filter-form',
    ]) ?>
    <fieldset>
        <legend><?= __('Filter Flights') ?></legend>
        <div class="filter-grid">
            <div>
                <?= $this->Form->control('airline_id', [
                    'label'   => __('Airline'),
                    'options' => $airlineOptions,
                    'empty'   => __('-- All Airlines --'),
                    'value'   => $this->request->getQuery('airline_id'),
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('country_id', [
                    'label'   => __('Country'),
                    'options' => $countryOptions,
                    'empty'   => __('-- All Countries --'),
                    'value'   => $this->request->getQuery('country_id'),
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('departure_airport_id', [
                    'label'   => __('Departure Airport'),
                    'options' => $airportOptions,
                    'empty'   => __('-- All --'),
                    'value'   => $this->request->getQuery('departure_airport_id'),
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('arrival_airport_id', [
                    'label'   => __('Arrival Airport'),
                    'options' => $airportOptions,
                    'empty'   => __('-- All --'),
                    'value'   => $this->request->getQuery('arrival_airport_id'),
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('departure_date', [
                    'label' => __('Departure Date'),
                    'type'  => 'date',
                    'value' => $this->request->getQuery('departure_date'),
                ]) ?>
            </div>
            <div>
                <?= $this->Form->control('max_price', [
                    'label'       => __('Max Price ($)'),
                    'type'        => 'number',
                    'min'         => 0,
                    'placeholder' => __('Any'),
                    'value'       => $this->request->getQuery('max_price'),
                ]) ?>
            </div>
        </div>
        <div class="filter-actions">
            <?= $this->Form->button(__('Filter'), ['class' => 'button']) ?>
            <?= $this->Html->link(__('Clear'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
        </div>
    </fieldset>
    <?= $this->Form->end() ?>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('airline_id', __('Airline')) ?></th>
                    <th><?= $this->Paginator->sort('departure_airport_id', __('From')) ?></th>
                    <th><?= $this->Paginator->sort('arrival_airport_id', __('To')) ?></th>
                    <th><?= $this->Paginator->sort('departure_time') ?></th>
                    <th><?= $this->Paginator->sort('arrival_time') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th><?= __('Duration') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($flights as $flight): ?>
                <tr>
                    <td><?= $this->Number->format($flight->id) ?></td>
                    <td>
                        <?= $flight->hasValue('airline')
                            ? $this->Html->link($flight->airline->name, ['controller' => 'Airlines', 'action' => 'view', $flight->airline->id])
                            : '-' ?>
                    </td>
                    <td>
                        <?php if ($flight->hasValue('departure_airport')): ?>
                            <?= $this->Html->link(
                                h($flight->departure_airport->city . ' (' . $flight->departure_airport->code . ')'),
                                ['controller' => 'Airports', 'action' => 'view', $flight->departure_airport->id]
                            ) ?>
                        <?php else: ?>-<?php endif ?>
                    </td>
                    <td>
                        <?php if ($flight->hasValue('arrival_airport')): ?>
                            <?= $this->Html->link(
                                h($flight->arrival_airport->city . ' (' . $flight->arrival_airport->code . ')'),
                                ['controller' => 'Airports', 'action' => 'view', $flight->arrival_airport->id]
                            ) ?>
                        <?php else: ?>-<?php endif ?>
                    </td>
                    <td><?= $flight->departure_time ? h($flight->departure_time->format('d M Y H:i')) : '-' ?></td>
                    <td><?= $flight->arrival_time   ? h($flight->arrival_time->format('d M Y H:i'))   : '-' ?></td>
                    <td><?= $this->Number->currency($flight->price, 'USD') ?></td>
                    <td>
                        <?php
                        if ($flight->departure_time && $flight->arrival_time) {
                            $mins = (int)(($flight->arrival_time->getTimestamp() - $flight->departure_time->getTimestamp()) / 60);
                            echo h(sprintf('%dh %02dm', intdiv($mins, 60), $mins % 60));
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'),   ['action' => 'view',   $flight->id]) ?>
                        <?= $this->Html->link(__('Edit'),   ['action' => 'edit',   $flight->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $flight->id],
                            ['confirm' => __('Are you sure you want to delete flight #{0}?', $flight->id)]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$flights->count()): ?>
                <tr>
                    <td colspan="9" style="text-align:center"><?= __('No flights found matching your filters.') ?></td>
                </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>

    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>