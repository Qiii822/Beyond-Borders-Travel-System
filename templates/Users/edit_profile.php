<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="account-page">
    <div class="account-card">
        <h1>Edit Profile</h1>
        <p class="account-subtitle">Update your personal information below.</p>

        <?= $this->Form->create($user) ?>

        <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control']) ?>
        <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control']) ?>
        <?= $this->Form->control('date_of_birth', [
            'type' => 'date',
            'label' => 'Date of Birth',
            'class' => 'form-control',
            'max' => date('Y-m-d', strtotime('-18 years'))
        ]) ?>
        <?= $this->Form->control('gender', [
            'type' => 'select',
            'options' => [
                'male' => 'Male',
                'female' => 'Female',
                'prefer not to say' => 'Prefer not to say'
            ],
            'label' => 'Gender',
            'class' => 'form-control'
        ]) ?>
        <?= $this->Form->control('phone_number', ['label' => 'Phone Number', 'class' => 'form-control']) ?>

        <div class="form-actions">
            <?= $this->Form->button('Save Changes', ['class' => 'button']) ?>
            <?= $this->Html->link(
                'Cancel',
                ['controller' => 'Users', 'action' => 'profile'],
                ['class' => 'button button-outline']
            ) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>
