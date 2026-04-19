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
            <?= $this->Form->control('email', [
                'class' => 'form-control',
                'label' => 'Email'
            ]) ?>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('roles', [
                'type' => 'select',
                'options' => [
                    'user' => 'User',
                    'admin' => 'Admin'
                ],
                'class' => 'form-control',
                'label' => 'User Role'
            ]) ?>
        </div>

        <div class="mb-3">
            <label style="font-weight: 600; color: #0B1F3B;">New Password</label>
            <p style="color: #6b7280; font-size: 0.85rem; margin: 0.25rem 0 0.5rem;">
                Leave blank to keep the current password.
            </p>

            <div style="position: relative;">
                <?= $this->Form->control('password', [
                    'class' => 'form-control',
                    'label' => false,
                    'id' => 'password-field',
                    'type' => 'password',
                    'value' => '',
                    'placeholder' => 'Enter new password',
                    'autocomplete' => 'new-password',
                    'required' => false,
                    'style' => 'padding-right: 4rem;'
                ]) ?>

                <button
                    type="button"
                    id="toggle-password"
                    style="
                        position: absolute;
                        right: 10px;
                        top: 50%;
                        transform: translateY(-50%);
                        background: none;
                        border: none;
                        cursor: pointer;
                        color: #1E88E5;
                        font-size: 0.85rem;
                        font-weight: 600;
                    "
                >
                    Show
                </button>
            </div>
        </div>

        <div class="mb-3">
            <?= $this->Form->control('is_active', [
                'type' => 'checkbox',
                'label' => 'Active Account'
            ]) ?>
        </div>

        <div class="form-actions" style="justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <?= $this->Form->button('Save Changes', ['class' => 'button']) ?>
                <?= $this->Html->link('Cancel', ['action' => 'index'], ['class' => 'button button-outline']) ?>
            </div>

            <?= $this->Form->postLink('Delete User', ['action' => 'delete', $user->id], [
                'confirm' => __('Are you sure you want to delete user #{0}?', $user->id),
                'class' => 'button',
                'style' => 'background-color: #dc2626;'
            ]) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>

<script>
    document.getElementById('toggle-password').addEventListener('click', function () {
        const field = document.getElementById('password-field');
        const button = this;

        if (field.type === 'password') {
            field.type = 'text';
            button.innerText = 'Hide';
        } else {
            field.type = 'password';
            button.innerText = 'Show';
        }
    });
</script>
