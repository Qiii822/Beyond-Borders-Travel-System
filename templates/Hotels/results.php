<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Hotel> $hotels
 * @var string|null $checkIn
 * @var string|null $checkOut
 */
?>
<div style="padding: 2rem 1rem;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <?= $this->element('hotel_progress_stepper', ['currentStep' => 1]) ?>
        <?= $this->Html->link('← Back to Search', ['action' => 'search'], ['class' => 'back-link']) ?>
        <h1 style="margin: 0.75rem 0 0; color: #0B1F3B;">Hotel Search Results</h1>
        
        <?php if (!empty($checkIn) || !empty($checkOut)): ?>
            <p style="color: #6b7280; margin: 0.25rem 0 1.5rem;">
                <?php if (!empty($checkIn) && !empty($checkOut)): ?>
                    Check-in: <?= h(date('d M Y', strtotime($checkIn))) ?> • Check-out: <?= h(date('d M Y', strtotime($checkOut))) ?>
                <?php elseif (!empty($checkIn)): ?>
                    Check-in: <?= h(date('d M Y', strtotime($checkIn))) ?>
                <?php endif; ?>
            </p>
        <?php endif; ?>

        <?php if (empty($hotels)): ?>
            <div style="padding: 3rem; text-align: center; background: #f9fafb; border-radius: 8px;">
                <h2 style="color: #6b7280; margin: 0;">No hotels found</h2>
                <p style="color: #9ca3af; margin: 0.5rem 0 1rem;">Try adjusting your search criteria</p>
                <?= $this->Html->link('← Back to Search', ['action' => 'search'], ['class' => 'button']) ?>
            </div>
        <?php else: ?>
            <div style="display: grid; gap: 1.5rem; margin-top: 2rem;">
                <?php foreach ($hotels as $hotel): ?>
                    <div class="admin-table-card" style="display: grid; grid-template-columns: 1fr auto; gap: 1.5rem; align-items: start;">
                        <div>
                            <h2 style="margin: 0 0 0.5rem; color: #0B1F3B; font-size: 1.5rem;">
                                <?= h($hotel->name) ?>
                            </h2>
                            <p style="margin: 0 0 1rem; color: #6b7280;">
                                <strong><?= h($hotel->city) ?></strong>, <?= $hotel->country ? h($hotel->country->country_name) : 'N/A' ?>
                            </p>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                                <div>
                                    <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Star Rating</div>
                                    <div style="margin-top: 0.25rem; font-size: 1.25rem;">
                                        <?php
                                            $rating = $hotel->star_rating ?: 0;
                                            echo str_repeat('★', $rating) . str_repeat('☆', 5 - $rating) ?: '—';
                                        ?>
                                    </div>
                                </div>

                                <?php if (!empty($checkIn) && !empty($checkOut)): ?>
                                    <div>
                                        <div style="font-size: 0.875rem; color: #6b7280; font-weight: 500;">Stay Duration</div>
                                        <div style="margin-top: 0.25rem;">
                                            <?php
                                                $checkInDt = new DateTime($checkIn);
                                                $checkOutDt = new DateTime($checkOut);
                                                $nights = $checkOutDt->diff($checkInDt)->days;
                                                echo $nights . ' night' . ($nights !== 1 ? 's' : '');
                                            ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                                <?= $this->Html->link('Book Now', 
                                    ['action' => 'confirm', $hotel->id, '?' => ['check_in' => $checkIn ?? '', 'check_out' => $checkOut ?? '', 'guests' => 1]], 
                                    ['class' => 'button button-outline', 'style' => 'padding: 8px 16px;']) ?>
                            </div>
                        </div>

                        <div style="text-align: right; min-width: 200px;">
                            <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Price per night</div>
                            <div style="font-size: 2rem; font-weight: 700; color: #0B1F3B; margin-bottom: 1rem;">
                                <?= $this->Number->currency($hotel->price_per_night, 'AUD') ?>
                            </div>
                            
                            <?php if (!empty($checkIn) && !empty($checkOut)): ?>
                                <div style="padding-top: 1rem; border-top: 1px solid #e5e7eb;">
                                    <div style="font-size: 0.875rem; color: #6b7280; margin-bottom: 0.5rem;">Total Estimated</div>
                                    <div style="font-size: 1.5rem; font-weight: 600; color: #059669;">
                                        <?php
                                            $checkInDt = new DateTime($checkIn);
                                            $checkOutDt = new DateTime($checkOut);
                                            $nights = $checkOutDt->diff($checkInDt)->days;
                                            $total = $hotel->price_per_night * $nights;
                                            echo $this->Number->currency($total, 'AUD');
                                        ?>
                                    </div>
                                    <div style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.25rem;">
                                        for <?= $nights ?> night<?= $nights !== 1 ? 's' : '' ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="paginator" style="margin-top: 3rem;">
                <ul class="pagination" style="justify-content: center;">
                    <?= $this->Paginator->first('<< ' . __('first')) ?>
                    <?= $this->Paginator->prev('< ' . __('previous')) ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next(__('next') . ' >') ?>
                    <?= $this->Paginator->last(__('last') . ' >>') ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>
