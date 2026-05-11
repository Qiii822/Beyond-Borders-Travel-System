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

        <?= $this->Form->create($user, ['type' => 'file']) ?>

        <div class="mb-3">
            <label style="font-weight: 600; color: #0B1F3B; display: block; margin-bottom: 0.5rem;">Profile Photo</label>
            <?php if (!empty($user->profile_photo)): ?>
                <img src="<?= h($user->profile_photo) ?>" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display: block; margin-bottom: 0.5rem;">
            <?php endif; ?>
            <input type="file" name="profile_photo" accept="image/*" class="form-control">
            <small style="color: #6b7280;">Upload a profile photo (PNG, JPG)</small>
            <?php if (!empty($user->profile_photo)): ?>
                <div style="margin-top: 0.5rem;">
                    <input type="checkbox" name="delete_photo" id="delete_photo" value="1">
                    <label for="delete_photo" style="color: #dc2626; font-size: 0.875rem;">Remove current photo</label>
                </div>
            <?php endif; ?>
        </div>

        <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
        <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
        <?= $this->Form->control('date_of_birth', [
            'type' => 'date',
            'label' => 'Date of Birth',
            'class' => 'form-control',
            'required' => true,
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
            'class' => 'form-control',
            'required' => true
        ]) ?>
        <?= $this->Form->control('phone_number', ['label' => 'Phone Number', 'type' => 'tel', 'class' => 'form-control', 'required' => true, 'maxlength' => 10,'pattern' => '^0[2-4,7-8]\d{8}$','title' => 'Please enter a 10 digit Australian phone number without spaces.']) ?>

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
