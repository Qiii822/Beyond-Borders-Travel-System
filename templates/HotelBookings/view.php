<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HotelBooking $hotelBooking
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Hotel Booking'), ['action' => 'edit', $hotelBooking->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Hotel Booking'), ['action' => 'delete', $hotelBooking->id], ['confirm' => __('Are you sure you want to delete # {0}?', $hotelBooking->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Hotel Bookings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Hotel Booking'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="hotelBookings view content">
            <h3><?= h($hotelBooking->status) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $hotelBooking->hasValue('user') ? $this->Html->link($hotelBooking->user->email, ['controller' => 'Users', 'action' => 'view', $hotelBooking->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Hotel') ?></th>
                    <td><?= $hotelBooking->hasValue('hotel') ? $this->Html->link($hotelBooking->hotel->name, ['controller' => 'Hotels', 'action' => 'view', $hotelBooking->hotel->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Room Type') ?></th>
                    <td><?= h($hotelBooking->room_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($hotelBooking->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($hotelBooking->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $this->Number->format($hotelBooking->price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Check In Date') ?></th>
                    <td><?= h($hotelBooking->check_in_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Check Out Date') ?></th>
                    <td><?= h($hotelBooking->check_out_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($hotelBooking->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($hotelBooking->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Special Requests') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($hotelBooking->special_requests)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>