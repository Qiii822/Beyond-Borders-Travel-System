<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\HotelBooking $hotelBooking
 * @var string[]|\Cake\Collection\CollectionInterface $users
 * @var string[]|\Cake\Collection\CollectionInterface $hotels
 */
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h3 class="mb-1">Edit Hotel Booking</h3>
                    <p class="text-muted mb-4">Update your hotel booking details. Your booking is currently <strong><?= h(ucfirst($hotelBooking->status)) ?></strong></p>

                    <?= $this->Form->create($hotelBooking, [
                        'class' => 'hotel-booking-form',
                        'novalidate' => true,
                    ]) ?>
                    
                    <fieldset>
                        <legend style="display: none;">Edit Hotel Booking</legend>

                        <!-- Hotel Selection -->
                        <div class="mb-4">
                            <h5 class="mb-3">Hotel</h5>
                            <?= $this->Form->control('hotel_id', [
                                'type' => 'select',
                                'options' => $hotels,
                                'class' => 'form-control',
                                'label' => ['text' => 'Hotel', 'class' => 'form-label'],
                                'required' => true,
                            ]) ?>
                        </div>

                        <!-- Date Selection -->
                        <div class="mb-4">
                            <h5 class="mb-3">Stay Dates</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <?= $this->Form->control('check_in_date', [
                                        'type' => 'date',
                                        'class' => 'form-control',
                                        'label' => ['text' => 'Check-in Date', 'class' => 'form-label'],
                                        'required' => true,
                                    ]) ?>
                                </div>
                                <div class="col-md-6">
                                    <?= $this->Form->control('check_out_date', [
                                        'type' => 'date',
                                        'class' => 'form-control',
                                        'label' => ['text' => 'Check-out Date', 'class' => 'form-label'],
                                        'required' => true,
                                    ]) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Room Details -->
                        <div class="mb-4">
                            <h5 class="mb-3">Room Details</h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <?= $this->Form->control('room_type', [
                                        'type' => 'text',
                                        'class' => 'form-control',
                                        'label' => ['text' => 'Room Type (e.g., Single, Double, Suite)', 'class' => 'form-label'],
                                        'placeholder' => 'e.g., Double Queen',
                                    ]) ?>
                                </div>
                            </div>
                        </div>

                        <!-- Special Requests -->
                        <div class="mb-4">
                            <h5 class="mb-3">Special Requests</h5>
                            <?= $this->Form->control('special_requests', [
                                'type' => 'textarea',
                                'class' => 'form-control',
                                'label' => ['text' => 'Special Requests (optional)', 'class' => 'form-label'],
                                'rows' => 4,
                                'placeholder' => 'Any special requests or requirements? E.g., high floor, late check-in, etc.',
                            ]) ?>
                        </div>

                        <!-- Hidden Fields -->
                        <?= $this->Form->control('user_id', ['type' => 'hidden']) %>
                    </fieldset>

                    <div class="d-flex gap-2 justify-content-between pt-4 border-top">
                        <?= $this->Html->link('← Back', ['action' => 'view', $hotelBooking->id], ['class' => 'btn btn-outline-secondary']) ?>
                        <div>
                            <?= $this->Form->button('Update Booking', [
                                'type' => 'submit',
                                'class' => 'btn btn-primary',
                            ]) ?>
                            <?= $this->Form->postLink('Delete Booking', ['action' => 'delete', $hotelBooking->id], [
                                'confirm' => 'Are you sure you want to delete this booking?',
                                'class' => 'btn btn-danger',
                            ]) ?>
                        </div>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </div>
    </div>
</div>
