<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HotelBooking $hotelBooking
 * @var \Cake\Collection\CollectionInterface|string[] $users
 * @var \Cake\Collection\CollectionInterface|string[] $hotels
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Hotel Bookings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="hotelBookings form content">
            <?= $this->Form->create($hotelBooking) ?>
            <fieldset>
                <legend><?= __('Add Hotel Booking') ?></legend>
                <?php
                    echo $this->Form->control('user_id', ['options' => $users, 'empty' => true]);
                    echo $this->Form->control('hotel_id', ['options' => $hotels]);
                    echo $this->Form->control('check_in_date');
                    echo $this->Form->control('check_out_date');
                    echo $this->Form->control('room_type');
                    echo $this->Form->control('status');
                    echo $this->Form->control('price');
                    echo $this->Form->control('special_requests');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
