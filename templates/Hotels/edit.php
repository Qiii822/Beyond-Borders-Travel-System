<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Hotel $hotel
 * @var string[]|\Cake\Collection\CollectionInterface $countries
 */
?>
<div class="admin-table-page">
    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Hotels', ['action' => 'index'], ['class' => 'back-link']) ?>
        <h1 style="margin: 0.5rem 0 0; color: #0B1F3B;"><?= __('Edit Hotel') ?> <small>#<?= $hotel->id ?></small></h1>
    </div>

    <div class="admin-table-card">
        <div style="padding: 2rem;">
            <?= $this->Form->create($hotel) ?>
            <fieldset>
                <legend style="display: none;"><?= __('Hotel Information') ?></legend>

                <div class="form-group mb-4">
                    <?= $this->Form->control('country_id', [
                        'options' => $countries,
                        'empty' => __('-- Select Country --'),
                        'label' => ['text' => __('Country'), 'class' => 'form-label'],
                        'class' => 'form-control',
                    ]) ?>
                </div>

                <div class="form-group mb-4">
                    <?= $this->Form->control('name', [
                        'label' => ['text' => __('Hotel Name'), 'class' => 'form-label'],
                        'class' => 'form-control',
                        'required' => true,
                    ]) ?>
                </div>

                <div class="form-group mb-4">
                    <?= $this->Form->control('city', [
                        'label' => ['text' => __('City'), 'class' => 'form-label'],
                        'class' => 'form-control',
                        'required' => true,
                    ]) ?>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <?= $this->Form->control('star_rating', [
                                'type' => 'select',
                                'options' => [
                                    1 => '1 Star',
                                    2 => '2 Stars',
                                    3 => '3 Stars',
                                    4 => '4 Stars',
                                    5 => '5 Stars',
                                ],
                                'empty' => __('-- Select Rating --'),
                                'label' => ['text' => __('Star Rating'), 'class' => 'form-label'],
                                'class' => 'form-control',
                            ]) ?>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-4">
                            <?= $this->Form->control('price_per_night', [
                                'type' => 'number',
                                'min' => 0,
                                'step' => '0.01',
                                'label' => ['text' => __('Price Per Night (AUD)'), 'class' => 'form-label'],
                                'class' => 'form-control',
                                'required' => true,
                            ]) ?>
                        </div>
                    </div>
                </div>
            </fieldset>

            <div style="display: flex; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
                <?= $this->Form->button(__('Save Changes'), ['type' => 'submit', 'class' => 'button']) ?>
                <?= $this->Html->link(__('Cancel'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
                <?= $this->Form->postLink(
                    __('Delete Hotel'),
                    ['action' => 'delete', $hotel->id],
                    ['class' => 'button button-danger', 'confirm' => __('Are you sure?')]
                ) ?>
            </div>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
