<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FlightEnquiry $flightEnquiry
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to My Enquiries', ['action' => 'myEnquiries'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;">Flight Enquiry Details</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Enquiry from <?= h(trim(($flightEnquiry->user->first_name ?? 'Unknown') . ' ' . ($flightEnquiry->user->last_name ?? '')) ?: $flightEnquiry->user->email) ?> • ID: <?= h($flightEnquiry->id) ?></p>
            </div>
            <div>
                <?php
                    $statusClasses = [
                        'pending' => 'status-pending',
                        'reviewing' => 'status-reviewing',
                        'booked' => 'status-handled',
                        'rejected' => 'status-rejected',
                    ];
                    $statusClass = $statusClasses[$flightEnquiry->status] ?? 'status-pending';
                ?>
                <span class="status-badge <?= $statusClass ?>" style="font-size: 1rem;"><?= h(ucfirst($flightEnquiry->status)) ?></span>
            </div>
        </div>
    </div>

    <?= $this->Flash->render() ?>

    <div class="admin-card">
        <h2 style="margin-top: 0;">Enquiry Information</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
            <div>
                <strong>Email:</strong> <?= $this->Html->link(h($flightEnquiry->user->email), 'mailto:' . $flightEnquiry->user->email) ?>
            </div>
            <div>
                <strong>Submitted:</strong> <?= h($flightEnquiry->date) ?>
            </div>
        </div>

        <h2>Trip Details</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
            <div>
                <strong>Trip Type:</strong> <?= h(ucfirst(str_replace('-', ' ', $flightEnquiry->trip_type))) ?>
            </div>
            <div>
                <strong>Passengers:</strong> <?= h($flightEnquiry->number_of_passengers) ?>
            </div>
            <div>
                <strong>Cabin Type:</strong> <?= h(ucfirst($flightEnquiry->cabin_type)) ?>
            </div>
        </div>

        <?php if (!empty($flightEnquiry->flight_enquiry_flights) && count($flightEnquiry->flight_enquiry_flights) > 0): ?>
            <h2>Selected Flights</h2>
            <?php foreach ($flightEnquiry->flight_enquiry_flights as $flightData): ?>
                <?php if (!empty($flightData->outbound_departure_airport)): ?>
                    <div class="flight-enquiry-type">Outbound Flight</div>
                    <div class="flight-enquiry-card">
                        <div class="flight-enquiry-card__airline">
                            <div class="flight-enquiry-card__airline-name"><?= h($flightData->outbound_airline_name) ?></div>
                        </div>
                        <div class="flight-enquiry-card__route">
                            <div class="flight-enquiry-card__endpoint">
                                <div class="flight-enquiry-card__time"><?= h(date('H:i', strtotime($flightData->outbound_departure_time))) ?></div>
                                <div class="flight-enquiry-card__code"><?= h($flightData->outbound_departure_airport) ?></div>
                            </div>
                            <div class="flight-enquiry-card__timeline">
                                <div class="flight-enquiry-card__line">
                                    <div class="flight-enquiry-card__dot"></div>
                                    <div class="flight-enquiry-card__dot"></div>
                                </div>
                                <div class="flight-enquiry-card__stops">Direct</div>
                            </div>
                            <div class="flight-enquiry-card__endpoint flight-enquiry-card__endpoint--right">
                                <div class="flight-enquiry-card__time"><?= h(date('H:i', strtotime($flightData->outbound_arrival_time ?? $flightData->outbound_departure_time))) ?></div>
                                <div class="flight-enquiry-card__code"><?= h($flightData->outbound_arrival_airport) ?></div>
                            </div>
                        </div>
                        <div class="flight-enquiry-card__price">
                            <div class="flight-enquiry-card__price-amount">$<?= h(number_format($flightData->outbound_price ?? 0, 2)) ?></div>
                            <div class="flight-enquiry-card__price-label">per person</div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (!empty($flightData->return_departure_airport)): ?>
                    <div class="flight-enquiry-type">Return Flight</div>
                    <div class="flight-enquiry-card">
                        <div class="flight-enquiry-card__airline">
                            <div class="flight-enquiry-card__airline-name"><?= h($flightData->return_airline_name) ?></div>
                        </div>
                        <div class="flight-enquiry-card__route">
                            <div class="flight-enquiry-card__endpoint">
                                <div class="flight-enquiry-card__time"><?= h(date('H:i', strtotime($flightData->return_departure_time))) ?></div>
                                <div class="flight-enquiry-card__code"><?= h($flightData->return_departure_airport) ?></div>
                            </div>
                            <div class="flight-enquiry-card__timeline">
                                <div class="flight-enquiry-card__line">
                                    <div class="flight-enquiry-card__dot"></div>
                                    <div class="flight-enquiry-card__dot"></div>
                                </div>
                                <div class="flight-enquiry-card__stops">Direct</div>
                            </div>
                            <div class="flight-enquiry-card__endpoint flight-enquiry-card__endpoint--right">
                                <div class="flight-enquiry-card__time"><?= h(date('H:i', strtotime($flightData->return_arrival_time ?? $flightData->return_departure_time))) ?></div>
                                <div class="flight-enquiry-card__code"><?= h($flightData->return_arrival_airport) ?></div>
                            </div>
                        </div>
                        <div class="flight-enquiry-card__price">
                            <div class="flight-enquiry-card__price-amount">$<?= h(number_format($flightData->return_price ?? 0, 2)) ?></div>
                            <div class="flight-enquiry-card__price-label">per person</div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($flightEnquiry->enquiry_passengers) && count($flightEnquiry->enquiry_passengers) > 0): ?>
            <h2>Passengers</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
                <?php foreach ($flightEnquiry->enquiry_passengers as $passengers): ?>
                    <div style="border: 1px solid var(--color-border-light); border-radius: 8px; padding: 1rem;">
                        <div style="font-weight: 700; margin-bottom: 0.5rem;">
                            <?= h(trim($passengers->first_name . ' ' . $passengers->last_name)) ?>
                        </div>
                        <div style="color: var(--color-muted); font-size: 0.9rem;">
                            <div><strong>Date of Birth:</strong> <?= h($passengers->date_of_birth) ?></div>
                            <div><strong>Gender:</strong> <?= h(ucfirst(str_replace('prefer not to say', 'Prefer not to say', $passengers->gender))) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($flightEnquiry->special_requests)): ?>
            <h2>Special Requests</h2>
            <div style="background: var(--color-surface-alt); border-radius: 8px; padding: 1.5rem;">
                <?= $this->Text->autoParagraph(h($flightEnquiry->special_requests)); ?>
            </div>
        <?php endif; ?>
    </div>
</div>
