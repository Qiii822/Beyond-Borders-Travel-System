<?php
/**
 * Booking Confirmation HTML email template
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Booking $booking the booking entity
 */
?>
<div class="content">
    <!-- START CENTERED WHITE CONTAINER -->
    <table role="presentation" class="main">
        <!-- START MAIN CONTENT AREA -->
        <tr>
            <td class="wrapper">
                <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                    <tr>
                        <td>
                            <h3>Booking Confirmation</h3>
                            <p>Hi <?= h($booking->first_name) ?>,</p>
                            <p>Thank you for your booking! Your reservation has been confirmed. Below are your booking details:</p>

                            <!-- Booking Header -->
                            <table role="presentation" border="1" cellpadding="1" cellspacing="0" style="width: 100%; border-collapse: collapse; margin: 1rem 0;">
                                <tr style="background-color: #f3f4f6;">
                                    <td style="padding: 0.5rem; font-weight: bold;">Booking Reference</td>
                                    <td style="padding: 0.5rem;">#<?= h($booking->id) ?></td>
                                </tr>
                                <tr>
                                    <td style="padding: 0.5rem; font-weight: bold;">Booking Date</td>
                                    <td style="padding: 0.5rem;"><?= h($booking->date ? $booking->date->format('d M Y H:i') : '') ?></td>
                                </tr>
                                <tr style="background-color: #f3f4f6;">
                                    <td style="padding: 0.5rem; font-weight: bold;">Status</td>
                                    <td style="padding: 0.5rem;"><?= h(ucfirst($booking->status)) ?></td>
                                </tr>
                            </table>

                            <!-- Flight Bookings -->
                            <?php if (!empty($booking->flight_bookings)): ?>
                                <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">✈ Flight Details</h4>
                                <?php foreach ($booking->flight_bookings as $flightBooking): ?>
                                    <table role="presentation" border="1" cellpadding="1" cellspacing="0" style="width: 100%; border-collapse: collapse; margin: 0.5rem 0;">
                                        <tr style="background-color: #f3f4f6;">
                                            <td colspan="2" style="padding: 0.5rem; font-weight: bold;">
                                                <?= h(ucfirst(str_replace('-', ' ', $flightBooking->trip_type))) ?> - 
                                                <?= h($flightBooking->number_of_passengers) ?> passenger<?= $flightBooking->number_of_passengers !== 1 ? 's' : '' ?> - 
                                                <?= h(ucfirst($flightBooking->cabin_type)) ?>
                                            </td>
                                        </tr>
                                        <?php if (!empty($flightBooking->flight_booking_flights)): ?>
                                            <?php foreach ($flightBooking->flight_booking_flights as $flightData): ?>
                                                <?php if (!empty($flightData->outbound_departure_airport)): ?>
                                                    <tr>
                                                        <td style="padding: 0.5rem; font-weight: bold;">Outbound</td>
                                                        <td style="padding: 0.5rem;">
                                                            <?= h($flightData->outbound_departure_airport) ?> → <?= h($flightData->outbound_arrival_airport) ?><br>
                                                            <?= h(date('d M Y H:i', strtotime($flightData->outbound_departure_time))) ?> - 
                                                            <?= h(date('H:i', strtotime($flightData->outbound_arrival_time ?? $flightData->outbound_departure_time))) ?><br>
                                                            <?= h($flightData->outbound_airline_name) ?> | $<?= h(number_format($flightData->outbound_price ?? 0, 2)) ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                                <?php if (!empty($flightData->return_departure_airport)): ?>
                                                    <tr>
                                                        <td style="padding: 0.5rem; font-weight: bold;">Return</td>
                                                        <td style="padding: 0.5rem;">
                                                            <?= h($flightData->return_departure_airport) ?> → <?= h($flightData->return_arrival_airport) ?><br>
                                                            <?= h(date('d M Y H:i', strtotime($flightData->return_departure_time))) ?> - 
                                                            <?= h(date('H:i', strtotime($flightData->return_arrival_time ?? $flightData->return_departure_time))) ?><br>
                                                            <?= h($flightData->return_airline_name) ?> | $<?= h(number_format($flightData->return_price ?? 0, 2)) ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </table>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <!-- Hotel Bookings -->
                            <?php if (!empty($booking->hotel_bookings)): ?>
                                <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">🏨 Hotel Details</h4>
                                <?php foreach ($booking->hotel_bookings as $hotelBooking): ?>
                                    <table role="presentation" border="1" cellpadding="1" cellspacing="0" style="width: 100%; border-collapse: collapse; margin: 0.5rem 0;">
                                        <tr style="background-color: #f3f4f6;">
                                            <td colspan="2" style="padding: 0.5rem; font-weight: bold;">
                                                <?php if ($hotelBooking->hasValue('hotel')): ?>
                                                    <?= h($hotelBooking->hotel->name) ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0.5rem; font-weight: bold;">Check-in</td>
                                            <td style="padding: 0.5rem;"><?= h($hotelBooking->check_in_date ? $hotelBooking->check_in_date->format('d M Y') : '—') ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0.5rem; font-weight: bold;">Check-out</td>
                                            <td style="padding: 0.5rem;"><?= h($hotelBooking->check_out_date ? $hotelBooking->check_out_date->format('d M Y') : '—') ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0.5rem; font-weight: bold;">Room Type</td>
                                            <td style="padding: 0.5rem;"><?= h(ucfirst($hotelBooking->room_type ?? 'Not specified')) ?></td>
                                        </tr>
                                        <tr style="background-color: #f3f4f6;">
                                            <td style="padding: 0.5rem; font-weight: bold;">Total Price</td>
                                            <td style="padding: 0.5rem; color: #059669; font-weight: bold;">$<?= number_format($hotelBooking->price ?? 0, 2) ?> AUD</td>
                                        </tr>
                                    </table>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <!-- Package Bookings -->
                            <?php if (!empty($booking->package_bookings)): ?>
                                <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">📦 Package Details</h4>
                                <?php foreach ($booking->package_bookings as $packageBooking): ?>
                                    <table role="presentation" border="1" cellpadding="1" cellspacing="0" style="width: 100%; border-collapse: collapse; margin: 0.5rem 0;">
                                        <tr style="background-color: #f3f4f6;">
                                            <td colspan="2" style="padding: 0.5rem; font-weight: bold;">
                                                <?php if ($packageBooking->hasValue('package')): ?>
                                                    <?= h($packageBooking->package->name) ?>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0.5rem; font-weight: bold;">Check-in</td>
                                            <td style="padding: 0.5rem;"><?= h($packageBooking->check_in_date ? $packageBooking->check_in_date->format('d M Y') : '—') ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0.5rem; font-weight: bold;">Check-out</td>
                                            <td style="padding: 0.5rem;"><?= h($packageBooking->check_out_date ? $packageBooking->check_out_date->format('d M Y') : '—') ?></td>
                                        </tr>
                                        <tr>
                                            <td style="padding: 0.5rem; font-weight: bold;">Passengers</td>
                                            <td style="padding: 0.5rem;"><?= h($packageBooking->number_of_passengers) ?></td>
                                        </tr>
                                        <tr style="background-color: #f3f4f6;">
                                            <td style="padding: 0.5rem; font-weight: bold;">Package Price</td>
                                            <td style="padding: 0.5rem; color: #059669; font-weight: bold;">$<?= number_format($packageBooking->price ?? 0, 2) ?> AUD</td>
                                        </tr>
                                    </table>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <!-- Passengers -->
                            <?php if (!empty($booking->booking_passengers)): ?>
                                <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">👥 Passengers</h4>
                                <table role="presentation" border="1" cellpadding="1" cellspacing="0" style="width: 100%; border-collapse: collapse;">
                                    <tr style="background-color: #f3f4f6;">
                                        <th style="padding: 0.5rem; text-align: left;">Name</th>
                                        <th style="padding: 0.5rem; text-align: left;">Date of Birth</th>
                                        <th style="padding: 0.5rem; text-align: left;">Gender</th>
                                    </tr>
                                    <?php foreach ($booking->booking_passengers as $passenger): ?>
                                        <tr>
                                            <td style="padding: 0.5rem;"><?= h(trim($passenger->first_name . ' ' . $passenger->last_name)) ?></td>
                                            <td style="padding: 0.5rem;"><?= h($passenger->date_of_birth) ?></td>
                                            <td style="padding: 0.5rem;"><?= h(ucfirst(str_replace('prefer not to say', 'Prefer not to say', $passenger->gender))) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                            <?php endif; ?>

                            <!-- Special Requests -->
                            <?php if (!empty($booking->special_requests)): ?>
                                <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">📝 Special Requests</h4>
                                <p style="background-color: #f3f4f6; padding: 1rem; border-radius: 4px;">
                                    <?= nl2br(h($booking->special_requests)) ?>
                                </p>
                            <?php endif; ?>

                            <!-- Contact Info -->
                            <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">📧 Contact Information</h4>
                            <p>
                                <strong>Email:</strong> <?= h($booking->email) ?><br>
                                <strong>Phone:</strong> <?= h($booking->phone ?: '—') ?>
                            </p>

                            <p style="margin-top: 1.5rem;">
                                For more details about your booking, please visit your account dashboard or contact our support team.
                            </p>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary">
                                <tbody>
                                <tr>
                                    <td align="left">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                            <tbody>
                                            <tr>
                                                <td><a href="<?= $this->Url->build(['controller' => 'Bookings', 'action' => 'view', $booking->id], ['fullBase' => true]) ?>" target="_blank">View Booking</a></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- END MAIN CONTENT AREA -->
    </table>
    <!-- END CENTERED WHITE CONTAINER -->
    <!-- START FOOTER -->
    <div class="footer">
        <table role="presentation" border="0" cellpadding="0" cellspacing="0">
            <tr>
                <td class="content-block">
                    This email is addressed to <?= h($booking->first_name) ?> <?= h($booking->last_name) ?> &lt;<?= h($booking->email) ?>&gt;<br>
                    Please discard this email if it not meant for you
                    <br>
                    <br>
                    Copyright &copy; <?= date("Y"); ?> Monash FIT Industry Experience
                </td>
            </tr>
        </table>
    </div>
    <!-- END FOOTER -->
</div>
