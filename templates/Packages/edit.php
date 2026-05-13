<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 * @var array $flights
 * @var array $hotels
 * @var array $items
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Packages', ['action' => 'index'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: var(--color-navy);"><?= __('Edit Package') ?></h1>
                <p style="color: var(--color-muted); margin: 0.25rem 0 0;">Update package details, pricing and included content.</p>
            </div>
            <span style="font-size: 0.8rem; color: var(--color-muted);">ID #<?= h($package->id) ?></span>
        </div>
    </div>

    <div class="admin-table-card">
        <div style="padding: 2rem;">
            <?= $this->Form->create($package) ?>
            <fieldset style="border: none; margin: 0; padding: 0;">
                <legend style="display: none;"><?= __('Package Information') ?></legend>

                <!-- ── Core details ──────────────────────────────── -->
                <div style="margin-bottom: 2rem; padding-bottom: 2rem; border-bottom: 1px solid var(--color-border);">
                    <h3 style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-muted); margin: 0 0 1.25rem;">Package Details</h3>

                    <div style="margin-bottom: 1.25rem;">
                        <?= $this->Form->control('name', [
                            'label' => ['text' => __('Package Name'), 'class' => 'form-label'],
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>

                    <div style="margin-bottom: 1.25rem;">
                        <?= $this->Form->control('description', [
                            'label' => ['text' => __('Description'), 'class' => 'form-label'],
                            'class' => 'form-control',
                            'rows' => 3,
                        ]) ?>
                    </div>

                    <div style="max-width: 260px;">
                        <?= $this->Form->control('base_price', [
                            'label' => ['text' => __('Base Price (AUD)'), 'class' => 'form-label'],
                            'class' => 'form-control',
                            'type' => 'number',
                            'min' => 0,
                            'step' => '0.01',
                            'required' => true,
                        ]) ?>
                    </div>
                </div>

                <!-- ── Included content ──────────────────────────── -->
                <div>
                    <h3 style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--color-muted); margin: 0 0 1.25rem;">Included Content</h3>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 1.5rem;">

                        <!-- Flights -->
                        <div>
                            <label class="form-label" style="display: block; font-weight: 600; color: var(--color-navy); margin-bottom: 0.5rem;">
                                ✈ <?= __('Flights') ?>
                            </label>
                            <div class="pkg-checkbox-group">
                                <?php if (!empty($flights)): ?>
                                    <?php foreach ($flights as $id => $label): ?>
                                        <label class="pkg-checkbox-item">
                                            <?= $this->Form->checkbox('flights._ids[]', [
                                                'value' => $id,
                                                'checked' => in_array($id, array_column($package->package_flights ?? [], 'flight_id')),
                                                'hiddenField' => false,
                                            ]) ?>
                                            <span><?= h($label) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="pkg-empty-note">No flights available.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Hotels -->
                        <div>
                            <label class="form-label" style="display: block; font-weight: 600; color: var(--color-navy); margin-bottom: 0.5rem;">
                                🏨 <?= __('Hotels') ?>
                            </label>
                            <div class="pkg-checkbox-group">
                                <?php if (!empty($hotels)): ?>
                                    <?php foreach ($hotels as $id => $label): ?>
                                        <label class="pkg-checkbox-item">
                                            <?= $this->Form->checkbox('hotels._ids[]', [
                                                'value' => $id,
                                                'checked' => in_array($id, array_column($package->package_hotels ?? [], 'hotel_id')),
                                                'hiddenField' => false,
                                            ]) ?>
                                            <span><?= h($label) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="pkg-empty-note">No hotels available.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Extras / Items -->
                        <div>
                            <label class="form-label" style="display: block; font-weight: 600; color: var(--color-navy); margin-bottom: 0.5rem;">
                                🎁 <?= __('Extras & Add-ons') ?>
                            </label>
                            <div class="pkg-checkbox-group">
                                <?php if (!empty($items)): ?>
                                    <?php foreach ($items as $id => $label): ?>
                                        <label class="pkg-checkbox-item">
                                            <?= $this->Form->checkbox('items._ids[]', [
                                                'value' => $id,
                                                'checked' => in_array($id, array_column($package->package_items ?? [], 'item_id')),
                                                'hiddenField' => false,
                                            ]) ?>
                                            <span><?= h($label) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="pkg-empty-note">No extras available.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>

            </fieldset>

            <!-- ── Actions ───────────────────────────────────────── -->
            <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--color-border); flex-wrap: wrap; align-items: center;">
                <?= $this->Form->button(__('Save Changes'), ['type' => 'submit', 'class' => 'button']) ?>
                <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                <div style="margin-left: auto;">
                    <?= $this->Form->postLink(
                        __('Delete Package'),
                        ['action' => 'delete', $package->id],
                        [
                            'confirm' => __('Are you sure you want to delete # {0}?', $package->id),
                            'class' => 'btn-action btn-action-danger',
                            'style' => 'padding: 8px 14px;',
                        ]
                    ) ?>
                </div>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<style>
.pkg-checkbox-group {
    border: 1px solid var(--color-border-input);
    border-radius: 8px;
    max-height: 220px;
    overflow-y: auto;
    background: var(--color-white);
}

.pkg-checkbox-item {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.55rem 0.9rem;
    cursor: pointer;
    font-size: 0.88rem;
    color: var(--color-text);
    border-bottom: 1px solid var(--color-border-light);
    transition: background 0.12s;
    margin: 0;
}

.pkg-checkbox-item:last-child {
    border-bottom: none;
}

.pkg-checkbox-item:hover {
    background: var(--color-navy-light);
}

.pkg-checkbox-item input[type="checkbox"] {
    width: 15px;
    height: 15px;
    accent-color: var(--color-navy-mid);
    flex-shrink: 0;
    cursor: pointer;
    margin: 0;
}

.pkg-checkbox-item span {
    line-height: 1.35;
}

.pkg-empty-note {
    padding: 1rem;
    color: var(--color-muted);
    font-size: 0.85rem;
    margin: 0;
    text-align: center;
}

.form-label {
    display: block;
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--color-navy);
    margin-bottom: 0.4rem;
}
</style>