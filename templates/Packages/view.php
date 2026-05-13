<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Package'), ['action' => 'edit', $package->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Package'), ['action' => 'delete', $package->id], ['confirm' => __('Are you sure you want to delete # {0}?', $package->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Packages'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Package'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="packages view content">
            <h3><?= h($package->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($package->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($package->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Base Price') ?></th>
                    <td><?= $this->Number->format($package->base_price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($package->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($package->modified) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($package->description)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Booking Packages') ?></h4>
                <?php if (!empty($package->booking_packages)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Booking Id') ?></th>
                            <th><?= __('Check In Date') ?></th>
                            <th><?= __('Check Out Date') ?></th>
                            <th><?= __('Number Of Passengers') ?></th>
                            <th><?= __('Price') ?></th>
                            <th><?= __('Created') ?></th>
                            <th><?= __('Modified') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($package->booking_packages as $bookingPackage) : ?>
                        <tr>
                            <td><?= h($bookingPackage->id) ?></td>
                            <td><?= h($bookingPackage->booking_id) ?></td>
                            <td><?= h($bookingPackage->check_in_date) ?></td>
                            <td><?= h($bookingPackage->check_out_date) ?></td>
                            <td><?= h($bookingPackage->number_of_passengers) ?></td>
                            <td><?= h($bookingPackage->price) ?></td>
                            <td><?= h($bookingPackage->created) ?></td>
                            <td><?= h($bookingPackage->modified) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'BookingPackages', 'action' => 'view', $bookingPackage->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'BookingPackages', 'action' => 'edit', $bookingPackage->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'BookingPackages', 'action' => 'delete', $bookingPackage->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $bookingPackage->id),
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
                <h4><?= __('Related Package Flights') ?></h4>
                <?php if (!empty($package->package_flights)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Flight Id') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($package->package_flights as $packageFlight) : ?>
                        <tr>
                            <td><?= h($packageFlight->id) ?></td>
                            <td><?= h($packageFlight->flight_id) ?></td>
                            <td><?= h($packageFlight->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'PackageFlights', 'action' => 'view', $packageFlight->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'PackageFlights', 'action' => 'edit', $packageFlight->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'PackageFlights', 'action' => 'delete', $packageFlight->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $packageFlight->id),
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
                <h4><?= __('Related Package Hotels') ?></h4>
                <?php if (!empty($package->package_hotels)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Hotel Id') ?></th>
                            <th><?= __('Nights') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($package->package_hotels as $packageHotel) : ?>
                        <tr>
                            <td><?= h($packageHotel->id) ?></td>
                            <td><?= h($packageHotel->hotel_id) ?></td>
                            <td><?= h($packageHotel->nights) ?></td>
                            <td><?= h($packageHotel->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'PackageHotels', 'action' => 'view', $packageHotel->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'PackageHotels', 'action' => 'edit', $packageHotel->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'PackageHotels', 'action' => 'delete', $packageHotel->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $packageHotel->id),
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
                <h4><?= __('Related Package Items') ?></h4>
                <?php if (!empty($package->package_items)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Item Id') ?></th>
                            <th><?= __('Quantity') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($package->package_items as $packageItem) : ?>
                        <tr>
                            <td><?= h($packageItem->id) ?></td>
                            <td><?= h($packageItem->item_id) ?></td>
                            <td><?= h($packageItem->quantity) ?></td>
                            <td><?= h($packageItem->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'PackageItems', 'action' => 'view', $packageItem->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'PackageItems', 'action' => 'edit', $packageItem->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'PackageItems', 'action' => 'delete', $packageItem->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $packageItem->id),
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