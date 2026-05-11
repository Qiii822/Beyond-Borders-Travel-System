<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Hotel $hotel
 */
?>
<div class="admin-table-page">
    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Hotels', ['action' => 'index'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;"><?= h($hotel->name) ?></h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;"><?= h($hotel->city) ?>, <?= $hotel->hasValue('country') ? h($hotel->country->country_name) : 'Unknown' ?></p>
            </div>
        </div>
    </div>

    <div class="admin-table-card">
        <div style="padding: 2rem;">
            <div class="row gy-4">
                <div class="col-md-6">
                    <h5 style="margin-bottom: 1rem; color: #0B1F3B;">Hotel Information</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">Hotel ID</div>
                            <div><?= $this->Number->format($hotel->id) ?></div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">Country</div>
                            <div><?= $hotel->hasValue('country') ? $this->Html->link($hotel->country->country_name, ['controller' => 'Countries', 'action' => 'view', $hotel->country->id]) : 'N/A' ?></div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">City</div>
                            <div><?= h($hotel->city) ?></div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">Star Rating</div>
                            <div><?php
                                if ($hotel->star_rating) {
                                    echo str_repeat('★', $hotel->star_rating) . str_repeat('☆', 5 - $hotel->star_rating) . ' (' . $hotel->star_rating . ')';
                                } else {
                                    echo 'Not rated';
                                }
                            ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 style="margin-bottom: 1rem; color: #0B1F3B;">Pricing & Dates</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">Price Per Night</div>
                            <div style="font-size: 1.25rem; font-weight: bold;"><?= $this->Number->currency($hotel->price_per_night, 'AUD') ?></div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">Created</div>
                            <div><?= h($hotel->created ? $hotel->created->format('d M Y') : 'N/A') ?></div>
                        </div>
                        <div class="col-md-6">
                            <div style="color: #6b7280; font-size: 0.875rem;">Last Modified</div>
                            <div><?= h($hotel->modified ? $hotel->modified->format('d M Y H:i') : 'N/A') ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($hotel->hotel_bookings) && count($hotel->hotel_bookings) > 0): ?>
            <div style="margin-top: 2rem; padding-top: 2rem; border-top: 1px solid #e5e7eb;">
                <h5 style="margin-bottom: 1rem; color: #0B1F3B;">Related Bookings (<?= count($hotel->hotel_bookings) ?>)</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Guest</th>
                                <th>Check-in</th>
                                <th>Check-out</th>
                                <th>Status</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($hotel->hotel_bookings as $booking): ?>
                            <tr>
                                <td><?= h($booking->id) ?></td>
                                <td><?= h(($booking->user->first_name ?? '') . ' ' . ($booking->user->last_name ?? '')) ?></td>
                                <td><?= h($booking->check_in_date) ?></td>
                                <td><?= h($booking->check_out_date) ?></td>
                                <td><span class="status-badge status-<?= h($booking->status) ?>"><?= ucfirst(h($booking->status)) ?></span></td>
                                <td><?= number_format($booking->price ?? 0, 2) ?> AUD</td>
                                <td>
                                    <?= $this->Html->link('View', ['controller' => 'HotelBookings', 'action' => 'view', $booking->id]) ?>
                                    <?= $this->Html->link('Edit', ['controller' => 'HotelBookings', 'action' => 'edit', $booking->id]) ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="display: flex; gap: 0.75rem; margin-top: 2rem;">
        <?= $this->Html->link('Edit Hotel', ['action' => 'edit', $hotel->id], ['class' => 'button']) ?>
        <?= $this->Form->postLink(
            'Delete Hotel',
            ['action' => 'delete', $hotel->id],
            [
                'class'   => 'button button-danger',
                'confirm' => 'Are you sure you want to delete this hotel?',
            ]
        ) ?>
        <?= $this->Html->link('Back to Hotels', ['action' => 'index'], ['class' => 'button button-outline']) ?>
    </div>

</div>