<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Airport $airport
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Airports', ['action' => 'index'], ['class' => 'back-link']) ?>
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
            <div>
                <h1 style="margin: 0; color: #0B1F3B;"><?= h($airport->name) ?></h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;"><?= h($airport->city) ?> (<?= h($airport->code) ?>)</p>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <?= $this->Html->link('Edit', ['action' => 'edit', $airport->id], ['class' => 'button button-small']) ?>
                <?= $this->Form->postLink(
                    'Delete',
                    ['action' => 'delete', $airport->id],
                    [
                        'method' => 'delete',
                        'confirm' => __('Are you sure you want to delete # {0}?', $airport->id),
                        'class' => 'button button-outline button-small',
                        'style' => 'color: var(--color-error-solid); border-color: var(--color-error-solid);'
                    ]
                ) ?>
            </div>
        </div>
    </div>

    <div class="airports view content">
        <div class="admin-card">
            <h2 style="margin-top: 0;">Airport Details</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div>
                    <strong>ID:</strong> <?= $this->Number->format($airport->id) ?>
                </div>
                <div>
                    <strong>Name:</strong> <?= h($airport->name) ?>
                </div>
                <div>
                    <strong>City:</strong> <?= h($airport->city) ?>
                </div>
                <div>
                    <strong>Country:</strong> <?= $airport->hasValue('country') ? $this->Html->link($airport->country->country_name, ['controller' => 'Countries', 'action' => 'view', $airport->country->id]) : '' ?>
                </div>
                <div>
                    <strong>Code:</strong> <?= h($airport->code) ?>
                </div>
            </div>
        </div>
    </div>
</div>