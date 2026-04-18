<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Airline $airline
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Airline'), ['action' => 'edit', $airline->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Airline'), ['action' => 'delete', $airline->id], ['confirm' => __('Are you sure you want to delete # {0}?', $airline->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Airlines'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Airline'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="airlines view content">
            <h3><?= h($airline->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($airline->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Code') ?></th>
                    <td><?= h($airline->code) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($airline->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Flights') ?></h4>
                <?php if (!empty($airline->flights)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Departure Airport Id') ?></th>
                            <th><?= __('Arrival Airport Id') ?></th>
                            <th><?= __('Departure Time') ?></th>
                            <th><?= __('Arrival Time') ?></th>
                            <th><?= __('Price') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($airline->flights as $flight) : ?>
                        <tr>
                            <td><?= h($flight->id) ?></td>
                            <td><?= h($flight->departure_airport_id) ?></td>
                            <td><?= h($flight->arrival_airport_id) ?></td>
                            <td><?= h($flight->departure_time) ?></td>
                            <td><?= h($flight->arrival_time) ?></td>
                            <td><?= h($flight->price) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Flights', 'action' => 'view', $flight->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Flights', 'action' => 'edit', $flight->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Flights', 'action' => 'delete', $flight->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $flight->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>