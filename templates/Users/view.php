<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
$this->layout = 'login'; // Uses your clean layout
?>
<div class="register-page">
    <div class="users form content">
        <legend>User Profile Details</legend>

        <div style="margin-bottom: 2rem;">
            <label style="color: #6b7280; font-size: 0.9rem;">Email Address</label>
            <p style="font-size: 1.2rem; font-weight: 600; color: #1e3a5f; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">
                <?= h($user->email) ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="color: #6b7280; font-size: 0.9rem;">First Name</label>
            <p style="font-size: 1.2rem; font-weight: 600; color: #1e3a5f; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">
                <?= h($user->first_name ?: 'Not set') ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label style="color: #6b7280; font-size: 0.9rem;">Last Name</label>
            <p style="font-size: 1.2rem; font-weight: 600; color: #1e3a5f; border-bottom: 1px solid #e5e7eb; padding-bottom: 5px;">
                <?= h($user->last_name ?: 'Not set') ?>
            </p>
        </div>

        <div class="form-actions">
            <?= $this->Html->link(__('EDIT PROFILE'), ['action' => 'edit', $user->id], ['class' => 'button']) ?>
            <?= $this->Html->link(__('BACK'), ['controller' => 'Pages', 'action' => 'display', 'home'], ['class' => 'button button-outline']) ?>
        </div>
    </div>
</div>
