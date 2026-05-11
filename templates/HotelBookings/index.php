<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\HotelBooking> $hotelBookings
 */
?>
<div class="hotelBookings index content">
    <?= $this->Html->link(__('New Hotel Booking'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Hotel Bookings') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('user_id') ?></th>
                    <th><?= $this->Paginator->sort('hotel_id') ?></th>
                    <th><?= $this->Paginator->sort('check_in_date') ?></th>
                    <th><?= $this->Paginator->sort('check_out_date') ?></th>
                    <th><?= $this->Paginator->sort('room_type') ?></th>
                    <th><?= $this->Paginator->sort('status') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($hotelBookings as $hotelBooking): ?>
                <tr>
                    <td><?= $this->Number->format($hotelBooking->id) ?></td>
                    <td><?= $hotelBooking->hasValue('user') ? $this->Html->link($hotelBooking->user->email, ['controller' => 'Users', 'action' => 'view', $hotelBooking->user->id]) : '' ?></td>
                    <td><?= $hotelBooking->hasValue('hotel') ? $this->Html->link($hotelBooking->hotel->name, ['controller' => 'Hotels', 'action' => 'view', $hotelBooking->hotel->id]) : '' ?></td>
                    <td><?= h($hotelBooking->check_in_date) ?></td>
                    <td><?= h($hotelBooking->check_out_date) ?></td>
                    <td><?= h($hotelBooking->room_type) ?></td>
                    <td><?= h($hotelBooking->status) ?></td>
                    <td><?= $this->Number->format($hotelBooking->price) ?></td>
                    <td><?= h($hotelBooking->created) ?></td>
                    <td><?= h($hotelBooking->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $hotelBooking->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $hotelBooking->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $hotelBooking->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $hotelBooking->id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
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