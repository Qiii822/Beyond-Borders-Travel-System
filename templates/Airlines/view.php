<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Airline $airline
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Airlines', ['action' => 'index'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;"><?= h($airline->name) ?></h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Airline Code: <?= h($airline->code) ?></p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <?= $this->Html->link('Edit', ['action' => 'edit', $airline->id], ['class' => 'button button-small']) ?>
                <?= $this->Form->postLink(
                    'Delete',
                    ['action' => 'delete', $airline->id],
                    [
                        'method' => 'delete',
                        'confirm' => __('Are you sure you want to delete # {0}?', $airline->id),
                        'class' => 'button button-outline button-small',
                        'style' => 'color: var(--color-error-solid); border-color: var(--color-error-solid);'
                    ]
                ) ?>
            </div>
        </div>
    </div>

    <div class="airlines view content">
        <div class="admin-card">
            <h2 style="margin-top: 0;">Airline Details</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <strong>ID:</strong> <?= $this->Number->format($airline->id) ?>
                </div>
                <div>
                    <strong>Name:</strong> <?= h($airline->name) ?>
                </div>
                <div>
                    <strong>Code:</strong> <?= h($airline->code) ?>
                </div>
            </div>
        </div>

        <div class="related" style="margin-top: 2rem;">
            <h2>Related Flights</h2>
            <?php if (!empty($airline->flights)) : ?>
                <div class="admin-table-card">
                    <table>
                        <thead>
                            <tr>
                                <th><?= __('ID') ?></th>
                                <th><?= __('From') ?></th>
                                <th><?= __('To') ?></th>
                                <th><?= __('Departure') ?></th>
                                <th><?= __('Arrival') ?></th>
                                <th><?= __('Price') ?></th>
                                <th class="actions"><?= __('Actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($airline->flights as $flight) : ?>
                            <tr>
                                <td><?= h($flight->id) ?></td>
                                <td>
                                    <?php if ($flight->hasValue('departure_airport')) : ?>
                                        <?= h($flight->departure_airport->city . ' (' . $flight->departure_airport->code . ')') ?>
                                    <?php else: ?>
                                        <?= h($flight->departure_airport_id) ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($flight->hasValue('arrival_airport')) : ?>
                                        <?= h($flight->arrival_airport->city . ' (' . $flight->arrival_airport->code . ')') ?>
                                    <?php else: ?>
                                        <?= h($flight->arrival_airport_id) ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= h($flight->departure_time) ?></td>
                                <td><?= h($flight->arrival_time) ?></td>
                                <td><?= $this->Number->currency($flight->price, 'USD') ?></td>
                                <td class="actions">
                                    <?= $this->Html->link(__('View'), ['controller' => 'Flights', 'action' => 'view', $flight->id], ['class' => 'btn-action btn-action-view']) ?>
                                    <?= $this->Html->link(__('Edit'), ['controller' => 'Flights', 'action' => 'edit', $flight->id], ['class' => 'btn-action btn-action-success']) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="admin-card">
                    <p style="margin: 0; color: var(--color-muted);">No flights found for this airline.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>