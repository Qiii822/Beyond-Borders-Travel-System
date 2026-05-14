<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 * @var \App\Model\Entity\Booking[] $recentBookings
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
                        <img 
                            src="<?= h($user->profile_photo) ?>" 
                            alt="Profile photo"
                            class="profile-avatar profile-avatar--photo"
                        >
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
                    <h1>My Bookings</h1>
                </div>

                <?php if (!empty($recentBookings)): ?>
                <div class="recent-enquiries">
                    <h3>Recent Bookings</h3>
                    <?php foreach ($recentBookings as $booking): ?>
                        <?php
                            $hasFlights = !empty($booking->flight_bookings);
                            $hasHotels  = !empty($booking->hotel_bookings);
                            $hasPackages = !empty($booking->package_bookings);

                            $types = [];
                            $badgeClasses = [];

                            if ($hasFlights) {
                                $types[] = 'Flight';
                                $badgeClasses[] = 'type-flight';
                            }

                            if ($hasHotels) {
                                $types[] = 'Hotel';
                                $badgeClasses[] = 'type-hotel';
                            }

                            if ($hasPackages) {
                                $types[] = 'Package';
                                $badgeClasses[] = 'type-package';
                            }

                            $typeLabel = !empty($types) ? implode(' + ', $types) : 'Booking';

                            if (count($badgeClasses) > 1) {
                                $typeBadge = 'type-combined';
                            } else {
                                $typeBadge = $badgeClasses[0] ?? 'type-other';
}

                            $summaryParts = [];
                            foreach ($booking->flight_bookings as $fb) {
                                $flights = $fb->flight_booking_flights ?? [];
                                if (!empty($flights)) {
                                    $f = $flights[0];
                                    if (!empty($f->outbound_departure_airport) && !empty($f->outbound_arrival_airport)) {
                                        $summaryParts[] = h($f->outbound_departure_airport) . ' → ' . h($f->outbound_arrival_airport)
                                            . ' (' . h(ucfirst(str_replace('-', ' ', $fb->trip_type))) . ', ' . h(ucfirst($fb->cabin_type)) . ')';
                                    }
                                }
                            }
                            foreach ($booking->hotel_bookings as $hb) {
                                if ($hb->hasValue('hotel')) {
                                    $nights = null;
                                    if (!empty($hb->check_in_date) && !empty($hb->check_out_date)) {
                                        $nights = $hb->check_out_date->diff($hb->check_in_date)->days;
                                    }
                                    $summaryParts[] = h($hb->hotel->name)
                                        . ($nights !== null ? ', ' . $nights . ' night' . ($nights !== 1 ? 's' : '') : '');
                                }
                            }
                            foreach ($booking->package_bookings as $pb) {
                                if ($pb->hasValue('package')) {
                                    $pkgNights = null;

                                    if (!empty($pb->check_in_date) && !empty($pb->check_out_date)) {
                                        $pkgNights = $pb->check_out_date->diff($pb->check_in_date)->days;
                                    }

                                    $summaryParts[] = h($pb->package->name)
                                        . ($pkgNights !== null
                                            ? ', ' . $pkgNights . ' night' . ($pkgNights !== 1 ? 's' : '')
                                            : '')
                                        . (!empty($pb->number_of_passengers)
                                            ? ', ' . $pb->number_of_passengers . ' passenger' . ($pb->number_of_passengers !== 1 ? 's' : '')
                                            : '');
                                }
                            }
                            $summary = implode(' • ', $summaryParts);

                            $statusClasses = [
                                'pending'   => 'status-pending',
                                'reviewing' => 'status-reviewing',
                                'booked'    => 'status-handled',
                                'rejected'  => 'status-rejected',
                            ];
                            $statusClass = $statusClasses[$booking->status] ?? 'status-pending';
                        ?>
                        <div class="enquiry-preview booking-preview">
                            <div class="enquiry-info">
                                <div class="preview-heading">
                                    <strong>#<?= h($booking->id) ?></strong>
                                    <span class="booking-type-badge <?= $typeBadge ?>"><?= h($typeLabel) ?></span>
                                </div>
                                <?php if ($summary): ?>
                                    <div class="booking-summary"><?= h($summary) ?></div>
                                <?php else: ?>
                                    <div class="booking-summary" style="color: #9ca3af;">No booking summary available</div>
                                <?php endif; ?>
                                <div class="preview-meta">
                                    <small><?= h($booking->date ? $booking->date->format('d/m/Y') : '') ?></small>
                                    <span class="status-badge <?= $statusClass ?>"><?= h(ucfirst($booking->status)) ?></span>
                                </div>
                            </div>
                            <?= $this->Html->link('View', ['controller' => 'Bookings', 'action' => 'view', $booking->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="recent-enquiries">
                    <p>No bookings yet.</p>
                </div>
                <?php endif; ?>

                <a href="<?= $this->Url->build(['controller' => 'Bookings', 'action' => 'myBookings']) ?>" class="primary-btn">
                    <?= !empty($recentBookings) ? 'View All Bookings' : 'Make a Booking' ?>
                </a>
            </div>
        </div>
    </div>
</div>
