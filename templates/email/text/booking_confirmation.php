<?php
/**
 * Booking Confirmation plain text email template
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking the booking entity
 */
?>
BOOKING CONFIRMATION

Hi <?= h($booking->first_name) ?>,

Thank you for your booking! Your reservation has been confirmed. Below are your booking details:

BOOKING DETAILS
===============
Booking Reference: #<?= h($booking->id) ?>
Booking Date: <?= h($booking->date ? $booking->date->format('d M Y H:i') : '') ?>
Status: <?= h(ucfirst($booking->status)) ?>

<?php if (!empty($booking->flight_bookings)): ?>
FLIGHT DETAILS
==============
<?php foreach ($booking->flight_bookings as $flightBooking): ?>
<?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?> - <?= h($flightBooking->number_of_passengers) ?> passenger<?= $flightBooking->number_of_passengers !== 1 ? 's' : '' ?> - <?= h(ucfirst($flightBooking->cabin_type)) ?>

<?php if (!empty($flightBooking->flight_booking_flights)): ?>
<?php foreach ($flightBooking->flight_booking_flights as $flightData): ?>
<?php if (!empty($flightData->outbound_departure_airport)): ?>
OUTBOUND FLIGHT
<?= h($flightData->outbound_departure_airport) ?> → <?= h($flightData->outbound_arrival_airport) ?>
Departure: <?= h(date('d M Y H:i', strtotime($flightData->outbound_departure_time))) ?>
Arrival: <?= h(date('d M Y H:i', strtotime($flightData->outbound_arrival_time ?? $flightData->outbound_departure_time))) ?>
Airline: <?= h($flightData->outbound_airline_name) ?>
Price: $<?= h(number_format($flightData->outbound_price ?? 0, 2)) ?> per person

<?php endif; ?>
<?php if (!empty($flightData->return_departure_airport)): ?>
RETURN FLIGHT
<?= h($flightData->return_departure_airport) ?> → <?= h($flightData->return_arrival_airport) ?>
Departure: <?= h(date('d M Y H:i', strtotime($flightData->return_departure_time))) ?>
Arrival: <?= h(date('d M Y H:i', strtotime($flightData->return_arrival_time ?? $flightData->return_departure_time))) ?>
Airline: <?= h($flightData->return_airline_name) ?>
Price: $<?= h(number_format($flightData->return_price ?? 0, 2)) ?> per person

<?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($booking->hotel_bookings)): ?>
HOTEL DETAILS
=============
<?php foreach ($booking->hotel_bookings as $hotelBooking): ?>
<?php if ($hotelBooking->hasValue('hotel')): ?>
Hotel: <?= h($hotelBooking->hotel->name) ?>
<?php endif; ?>
Check-in: <?= h($hotelBooking->check_in_date ? $hotelBooking->check_in_date->format('d M Y') : '—') ?>
Check-out: <?= h($hotelBooking->check_out_date ? $hotelBooking->check_out_date->format('d M Y') : '—') ?>
Room Type: <?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?>
Total Price: $<?= number_format($hotelBooking->price ?? 0, 2) ?> AUD

<?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($booking->package_bookings)): ?>
PACKAGE DETAILS
===============
<?php foreach ($booking->package_bookings as $packageBooking): ?>
<?php if ($packageBooking->hasValue('package')): ?>
Package: <?= h($packageBooking->package->name) ?>
<?php endif; ?>
Check-in: <?= h($packageBooking->check_in_date ? $packageBooking->check_in_date->format('d M Y') : '—') ?>
Check-out: <?= h($packageBooking->check_out_date ? $packageBooking->check_out_date->format('d M Y') : '—') ?>
Passengers: <?= h($packageBooking->number_of_passengers) ?>
Package Price: $<?= number_format($packageBooking->price ?? 0, 2) ?> AUD

<?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($booking->booking_passengers)): ?>
PASSENGERS
==========
<?php foreach ($booking->booking_passengers as $i => $passenger): ?>
Passenger <?= $i + 1 ?>: <?= h(trim($passenger->first_name . ' ' . $passenger->last_name)) ?>
Date of Birth: <?= h($passenger->date_of_birth) ?>
Gender: <?= h(ucfirst(str_replace('prefer not to say', 'Prefer not to say', $passenger->gender))) ?>

<?php endforeach; ?>
<?php endif; ?>

<?php if (!empty($booking->special_requests)): ?>
SPECIAL REQUESTS
================
<?= h($booking->special_requests) ?>

<?php endif; ?>

CONTACT INFORMATION
===================
Email: <?= h($booking->email) ?>
Phone: <?= h($booking->phone ?: '—') ?>

For more details about your booking, please visit your account dashboard or contact our support team.

View Booking: <?= $this->Url->build(['controller' => 'Bookings', 'action' => 'view', $booking->id], ['fullBase' => true]) ?>

---

This email is addressed to <?= h($booking->first_name) ?> <?= h($booking->last_name) ?> <<?= h($booking->email) ?>>
Please discard this email if it not meant for you.

Copyright © <?= date("Y"); ?> Monash FIT Industry Experience
