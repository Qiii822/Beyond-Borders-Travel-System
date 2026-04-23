<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Airline $airline
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Airlines', ['action' => 'index'], ['class' => 'back-link']) ?>
        <div style="margin-top: 0.75rem;">
            <h1 style="margin: 0; color: #0B1F3B;">Edit Airline</h1>
            <p style="color: #6b7280; margin: 0.25rem 0 0;">Update airline information</p>
        </div>
    </div>

    <div class="airlines form content">
        <div class="admin-card">
            <?= $this->Form->create($airline) ?>
            <fieldset>
                <legend>Airline Information</legend>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <?= $this->Form->control('name', [
                        'label' => 'Airline Name',
                        'class' => 'form-control'
                    ]) ?>
                    <?= $this->Form->control('code', [
                        'label' => 'Airline Code',
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </fieldset>
            <div class="form-actions">
                <?= $this->Form->button(__('Update Airline'), ['class' => 'button']) ?>
                <?= $this->Html->link('Cancel', ['action' => 'view', $airline->id], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
