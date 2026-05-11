<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="account-page">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="account-card">

                <div class="account-header">
                    <h1>My Account</h1>

                    <?= $this->Html->link(
                        'Edit Profile',
                        ['controller' => 'Users', 'action' => 'editProfile'],
                        ['class' => 'button edit-btn']
                    ) ?>
                </div>

                <div class="text-center mb-3">
                    <?php if (!empty($user->profile_photo)): ?>
                        <img src="<?= h($user->profile_photo) ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display: block; margin: 0 auto;">
                    <?php else: ?>
                        <div class="profile-avatar">
                            <?= h(strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1))) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <p class="account-subtitle">Here is your profile information.</p>

                <div class="account-info">
                    <div><strong>First Name:</strong> <?= h($user->first_name) ?></div>
                    <div><strong>Last Name:</strong> <?= h($user->last_name) ?></div>
                    <div><strong>Email:</strong> <?= h($user->email) ?></div>
                    <div><strong>Date of Birth:</strong> <?= h($user->date_of_birth->format('d/m/Y')) ?></div>
                    <div><strong>Gender:</strong> <?= h($user->gender) ?></div>
                    <div><strong>Phone Number:</strong> <?= h($user->phone_number) ?></div>
                </div>

            </div>
        </div>

        <div class="col-lg-6">
            <div class="account-card">
                <div class="account-header">
                    <h1>My Flight Bookings</h1>
                </div>

                <?php if (!empty($flightBookings)): ?>
                <div class="recent-enquiries">
                    <h3>Recent Bookings</h3>
                    <?php foreach ($flightBookings as $enquiry): ?>
                        <?php
                        $arrivalAirportId = !empty($enquiry->flight_booking_flights) && !empty($enquiry->flight_booking_flights[0]->flight) ? $enquiry->flight_booking_flights[0]->flight->arrival_airport_id : null;
                        $destination = $arrivalAirportId && isset($airportMap[$arrivalAirportId]) ? $airportMap[$arrivalAirportId] : 'Unknown';
                        $tripLabel = $enquiry->trip_type === 'one-way' ? 'One way trip to' : 'Return trip to';
                        ?>
                        <div class="enquiry-preview">
                            <div class="enquiry-info">
                                <strong>#<?= h($enquiry->id) ?> - <?= h($tripLabel . ' ' . $destination) ?></strong>
                                <span class="status-badge status-<?= h($enquiry->status) ?>"><?= h(ucfirst($enquiry->status)) ?></span>
                                <small><?= h($enquiry->created->format('d/m/Y')) ?></small>
                            </div>
                            <?= $this->Html->link('View', ['controller' => 'FlightBookings', 'action' => 'view', $enquiry->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="recent-enquiries">
                    <p>No Bookings Found</p>
                </div>
                <?php endif; ?>

                <a href="<?= $this->Url->build(['controller' => 'FlightBookings', 'action' => 'myBookings']) ?>" class="primary-btn">
                    <?= !empty($flightBookings) ? 'View All' : 'Make a Booking' ?>
                </a>
            </div>
        </div>
    </div>
</div>
