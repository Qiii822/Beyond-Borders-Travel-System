<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Hotel $hotel
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Hotel'), ['action' => 'edit', $hotel->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Hotel'), ['action' => 'delete', $hotel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $hotel->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Hotels'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Hotel'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="hotels view content">
            <h3><?= h($hotel->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Country') ?></th>
                    <td><?= $hotel->hasValue('country') ? $this->Html->link($hotel->country->country_name, ['controller' => 'Countries', 'action' => 'view', $hotel->country->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($hotel->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('City') ?></th>
                    <td><?= h($hotel->city) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($hotel->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price Per Night') ?></th>
                    <td><?= $this->Number->format($hotel->price_per_night) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($hotel->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($hotel->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Star Rating') ?></th>
                    <td><?= $hotel->star_rating ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Hotel Bookings') ?></h4>
                <?php if (!empty($hotel->hotel_bookings)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('User Id') ?></th>
                            <th><?= __('Check In Date') ?></th>
                            <th><?= __('Check Out Date') ?></th>
                            <th><?= __('Room Type') ?></th>
                            <th><?= __('Status') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Special Requests') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($hotel->hotel_bookings as $hotelBooking) : ?>
                        <tr>
                            <td><?= h($hotelBooking->id) ?></td>
                            <td><?= h($hotelBooking->user_id) ?></td>
                            <td><?= h($hotelBooking->check_in_date) ?></td>
                            <td><?= h($hotelBooking->check_out_date) ?></td>
                            <td><?= h($hotelBooking->room_type) ?></td>
                            <td><?= h($hotelBooking->status) ?></td>
                            <td><?= h($hotelBooking->price) ?></td>
                            <td><?= h($hotelBooking->special_requests) ?></td>
                            <td><?= h($hotelBooking->created) ?></td>
                            <td><?= h($hotelBooking->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'HotelBookings', 'action' => 'view', $hotelBooking->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'HotelBookings', 'action' => 'edit', $hotelBooking->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'HotelBookings', 'action' => 'delete', $hotelBooking->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $hotelBooking->id),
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