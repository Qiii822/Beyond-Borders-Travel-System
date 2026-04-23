<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Airport $airport
 * @var string[]|\Cake\Collection\CollectionInterface $countries
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Airports', ['action' => 'index'], ['class' => 'back-link']) ?>
        <div style="margin-top: 0.75rem;">
            <h1 style="margin: 0; color: #0B1F3B;">Edit Airport</h1>
            <p style="color: #6b7280; margin: 0.25rem 0 0;">Update airport information</p>
        </div>
    </div>

    <div class="airports form content">
        <div class="admin-card">
            <?= $this->Form->create($airport) ?>
            <fieldset>
                <legend>Airport Information</legend>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                    <?= $this->Form->control('name', [
                        'label' => 'Airport Name',
                        'class' => 'form-control'
                    ]) ?>
                    <?= $this->Form->control('city', [
                        'label' => 'City',
                        'class' => 'form-control'
                    ]) ?>
                    <?= $this->Form->control('country_id', [
                        'options' => $countries,
                        'label' => 'Country',
                        'class' => 'form-control'
                    ]) ?>
                    <?= $this->Form->control('code', [
                        'label' => 'Airport Code',
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </fieldset>
            <div class="form-actions">
                <?= $this->Form->button(__('Update Airport'), ['class' => 'button']) ?>
                <?= $this->Html->link('Cancel', ['action' => 'view', $airport->id], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
