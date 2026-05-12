<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking
 * @var string[]|\Cake\Collection\CollectionInterface $users
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $booking->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $booking->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Bookings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="bookings form content">
            <?= $this->Form->create($booking) ?>
            <fieldset>
                <legend><?= __('Edit Booking') ?></legend>
                <?php
                    echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
                    echo $this->Form->control('first_name');
                    echo $this->Form->control('last_name');
                    echo $this->Form->control('email');
                    echo $this->Form->control('phone');
                    echo $this->Form->control('status');
                    echo $this->Form->control('special_requests');
                    echo $this->Form->control('date');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>

            <div class="related-bookings content" style="margin-top: 2rem;">
                <h4><?= __('Child Booking Management') ?></h4>
                <?php if (!empty($booking->flight_bookings)): ?>
                    <div class="section" style="margin-top: 1rem;">
                        <h5><?= __('Flight Bookings') ?></h5>
                        <ul>
                            <?php foreach ($booking->flight_bookings as $flightBooking): ?>
                                <li>
                                    <?= $this->Html->link(
                                        __('Manage Flight Booking #{0}', $flightBooking->id),
                                        ['controller' => 'FlightBookings', 'action' => 'manage', $flightBooking->id]
                                    ) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (!empty($booking->hotel_bookings)): ?>
                    <div class="section" style="margin-top: 1rem;">
                        <h5><?= __('Hotel Bookings') ?></h5>
                        <ul>
                            <?php foreach ($booking->hotel_bookings as $hotelBooking): ?>
                                <li>
                                    <?= $this->Html->link(
                                        __('Manage Hotel Booking #{0}', $hotelBooking->id),
                                        ['controller' => 'HotelBookings', 'action' => 'manage', $hotelBooking->id]
                                    ) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (empty($booking->flight_bookings) && empty($booking->hotel_bookings)): ?>
                    <p><?= __('No flight or hotel bookings are attached to this unified booking.') ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
