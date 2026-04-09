<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
// Use the same layout as login/register for consistency
$this->layout = 'login';
?>
<div class="register-page">
    <div class="users form content">
        <legend>Your Profile</legend>

        <div class="profile-info" style="margin-top: 1rem;">
            <div class="input">
                <label>Email Address</label>
                <p style="padding: 10px; background: #f3f4f6; border-radius: 8px;">
                    <?= h($user->email) ?>
                </p>
            </div>

            <div class="input">
                <label>First Name</label>
                <p style="padding: 10px; background: #f3f4f6; border-radius: 8px;">
                    <?= h($user->first_name ?: 'Not set') ?>
                </p>
            </div>

            <div class="input">
                <label>Last Name</label>
                <p style="padding: 10px; background: #f3f4f6; border-radius: 8px;">
                    <?= h($user->last_name ?: 'Not set') ?>
                </p>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 2rem;">
            <?= $this->Html->link(__('EDIT PROFILE'), ['action' => 'edit', $user->id], ['class' => 'button']) ?>
            <?= $this->Html->link(__('LOGOUT'), ['controller' => 'Auth', 'action' => 'logout'], ['class' => 'button button-outline']) ?>
        </div>
    </div>
</div>
