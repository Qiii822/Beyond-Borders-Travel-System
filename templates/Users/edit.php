<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>
<div class="admin-table-page">

    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Users', ['action' => 'index'], ['class' => 'back-link']) ?>
        <h1 style="margin: 0.75rem 0 0.25rem; color: #0B1F3B;">Edit User</h1>
        <p style="color: #6b7280; margin: 0;">Update user account details.</p>
    </div>

    <div class="account-card">
        <?= $this->Form->create($user) ?>

        <div class="mb-3">
            <?= $this->Form->control('email', ['label' => 'Email Address', 'class' => 'form-control', 'type' => 'email', 'required' => true])?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('phone_number', ['label' => 'Phone Number', 'type' => 'tel', 'class' => 'form-control', 'required' => true, 'maxlength' => 10,'pattern' => '^0[2-4,7-8]\d{8}$','title' => 'Please enter a 10 digit Australian phone number without spaces.']) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('roles', [
                'type' => 'select',
                'options' => [
                    'customer' => 'Customer',
                    'admin' => 'Admin'
                ],
                'class' => 'form-control',
                'required' => true,
                'label' => 'User Role'
            ]) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('date_of_birth', [
                'type' => 'date',
                'class' => 'form-control',
                'label' => 'Date of Birth',
                'required' => true,
                'max' => date('Y-m-d', strtotime('-18 years'))
            ]) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('gender', [
                'type' => 'select',
                'options' => [
                    'male' => 'Male',
                    'female' => 'Female',
                    'prefer not to say' => 'Prefer not to say'
                ],
                'empty' => 'Select Gender',
                'label' => 'Gender',
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>

        <div class="mb-3">
            <label style="font-weight: 600; color: #0B1F3B;">New Password</label>
            <p style="color: #6b7280; font-size: 0.85rem; margin: 0.25rem 0 0.5rem;">
                Leave blank to keep the current password.
            </p>

            <div style="position: relative;">
                <?= $this->Form->control('password', [
                    'class' => 'form-control password-input',
                    'label' => false,
                    'id' => 'password-field',
                    'type' => 'password',
                    'value' => '',
                    'placeholder' => 'Enter new password',
                    'autocomplete' => 'new-password',
                    'required' => false,
                    'style' => 'padding-right: 4rem;'
                ]) ?>
                <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
            </div>

        </div>

        <div class="mb-3">
            <label style="font-weight: 600; color: #0B1F3B;">Confirm Password</label>
            <p style="color: #6b7280; font-size: 0.85rem; margin: 0.25rem 0 0.5rem;">
                Leave blank to keep the current password.
            </p>

            <div style="position: relative;">
                <?= $this->Form->control('password_confirm', [
                    'class' => 'form-control password-input',
                    'label' => false,
                    'id' => 'password-confirm',
                    'type' => 'password',
                    'value' => '',
                    'placeholder' => 'Confirm new password',
                    'required' => false,
                    'style' => 'padding-right: 4rem;'
                ]) ?>
                <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
            </div>

        </div>

        <div class="form-actions" style="justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <?php if ($user->roles !== 'admin'): ?>
                    <?= $this->Form->postLink('Delete User', ['action' => 'delete', $user->id], [
                        'confirm' => __('Are you sure you want to delete user #{0}?', $user->id),
                        'class' => 'button button-outline',
                        'style' => 'color: #dc2626 !important; border-color: #dc2626 !important; background-color: #fef2f2 !important;'
                    ]) ?>
                <?php endif; ?>
                <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>
            <?= $this->Form->button('Save Changes', ['class' => 'button']) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>


