<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Booking'), ['action' => 'edit', $booking->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Booking'), ['action' => 'delete', $booking->id], ['confirm' => __('Are you sure you want to delete # {0}?', $booking->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Bookings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Booking'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="bookings view content">
            <h3><?= h($booking->first_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('User') ?></th>
                    <td><?= $booking->hasValue('user') ? $this->Html->link($booking->user->email, ['controller' => 'Users', 'action' => 'view', $booking->user->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('First Name') ?></th>
                    <td><?= h($booking->first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Last Name') ?></th>
                    <td><?= h($booking->last_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Email') ?></th>
                    <td><?= h($booking->email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Phone') ?></th>
                    <td><?= h($booking->phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Status') ?></th>
                    <td><?= h($booking->status) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($booking->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date') ?></th>
                    <td><?= h($booking->date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($booking->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($booking->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Special Requests') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($booking->special_requests)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Booking Passengers') ?></h4>
                <?php if (!empty($booking->booking_passengers)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('First Name') ?></th>
                            <th><?= __('Last Name') ?></th>
                            <th><?= __('Date Of Birth') ?></th>
                            <th><?= __('Gender') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($booking->booking_passengers as $bookingPassenger) : ?>
                        <tr>
                            <td><?= h($bookingPassenger->id) ?></td>
                            <td><?= h($bookingPassenger->first_name) ?></td>
                            <td><?= h($bookingPassenger->last_name) ?></td>
                            <td><?= h($bookingPassenger->date_of_birth) ?></td>
                            <td><?= h($bookingPassenger->gender) ?></td>
                            <td><?= h($bookingPassenger->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'BookingPassengers', 'action' => 'view', $bookingPassenger->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'BookingPassengers', 'action' => 'edit', $bookingPassenger->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'BookingPassengers', 'action' => 'delete', $bookingPassenger->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $bookingPassenger->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Flight Booking Flights') ?></h4>
                <?php if (!empty($booking->flight_booking_flights)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Outbound Flight Id') ?></th>
                            <th><?= __('Return Flight Id') ?></th>
                            <th><?= __('Outbound Airline Name') ?></th>
                            <th><?= __('Outbound Departure Airport') ?></th>
                            <th><?= __('Outbound Arrival Airport') ?></th>
                            <th><?= __('Outbound Departure Time') ?></th>
                            <th><?= __('Outbound Arrival Time') ?></th>
                            <th><?= __('Outbound Price') ?></th>
                            <th><?= __('Return Airline Name') ?></th>
                            <th><?= __('Return Departure Airport') ?></th>
                            <th><?= __('Return Arrival Airport') ?></th>
                            <th><?= __('Return Departure Time') ?></th>
                            <th><?= __('Return Arrival Time') ?></th>
                            <th><?= __('Return Price') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($booking->flight_booking_flights as $flightBookingFlight) : ?>
                        <tr>
                            <td><?= h($flightBookingFlight->id) ?></td>
                            <td><?= h($flightBookingFlight->outbound_flight_id) ?></td>
                            <td><?= h($flightBookingFlight->return_flight_id) ?></td>
                            <td><?= h($flightBookingFlight->outbound_airline_name) ?></td>
                            <td><?= h($flightBookingFlight->outbound_departure_airport) ?></td>
                            <td><?= h($flightBookingFlight->outbound_arrival_airport) ?></td>
                            <td><?= h($flightBookingFlight->outbound_departure_time) ?></td>
                            <td><?= h($flightBookingFlight->outbound_arrival_time) ?></td>
                            <td><?= h($flightBookingFlight->outbound_price) ?></td>
                            <td><?= h($flightBookingFlight->return_airline_name) ?></td>
                            <td><?= h($flightBookingFlight->return_departure_airport) ?></td>
                            <td><?= h($flightBookingFlight->return_arrival_airport) ?></td>
                            <td><?= h($flightBookingFlight->return_departure_time) ?></td>
                            <td><?= h($flightBookingFlight->return_arrival_time) ?></td>
                            <td><?= h($flightBookingFlight->return_price) ?></td>
                            <td><?= h($flightBookingFlight->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'FlightBookingFlights', 'action' => 'view', $flightBookingFlight->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'FlightBookingFlights', 'action' => 'edit', $flightBookingFlight->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'FlightBookingFlights', 'action' => 'delete', $flightBookingFlight->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $flightBookingFlight->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Flight Bookings') ?></h4>
                <?php if (!empty($booking->flight_bookings)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Cabin Type') ?></th>
                            <th><?= __('Trip Type') ?></th>
                            <th><?= __('Number Of Passengers') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($booking->flight_bookings as $flightBooking) : ?>
                        <tr>
                            <td><?= h($flightBooking->id) ?></td>
                            <td><?= h($flightBooking->cabin_type) ?></td>
                            <td><?= h($flightBooking->trip_type) ?></td>
                            <td><?= h($flightBooking->number_of_passengers) ?></td>
                            <td><?= h($flightBooking->created) ?></td>
                            <td><?= h($flightBooking->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'FlightBookings', 'action' => 'view', $flightBooking->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'FlightBookings', 'action' => 'edit', $flightBooking->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'FlightBookings', 'action' => 'delete', $flightBooking->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $flightBooking->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Hotel Bookings') ?></h4>
                <?php if (!empty($booking->hotel_bookings)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Hotel Id') ?></th>
                            <th><?= __('Check In Date') ?></th>
                            <th><?= __('Check Out Date') ?></th>
                            <th><?= __('Room Type') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($booking->hotel_bookings as $hotelBooking) : ?>
                        <tr>
                            <td><?= h($hotelBooking->id) ?></td>
                            <td><?= h($hotelBooking->hotel_id) ?></td>
                            <td><?= h($hotelBooking->check_in_date) ?></td>
                            <td><?= h($hotelBooking->check_out_date) ?></td>
                            <td><?= h($hotelBooking->room_type) ?></td>
                            <td><?= h($hotelBooking->price) ?></td>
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