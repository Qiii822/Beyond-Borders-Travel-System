<div class="register-page">
    <div class="users form content">
        <legend>User Profile Details</legend>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">Email Address</label>
            <p class="profile-value">
                <?= h($user->email) ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">First Name</label>
            <p class="profile-value">
                <?= h($user->first_name ?: 'Not set') ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">Last Name</label>
            <p class="profile-value">
                <?= h($user->last_name ?: 'Not set') ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">Phone Number</label>
            <p class="profile-value">
                <?= h($user->phone_number ?: 'Not set') ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">User Role</label>
            <p class="profile-value">
                <?= h(ucfirst($user->roles ?: 'Not set')) ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">Date of Birth</label>
            <p class="profile-value">
                <?= $user->date_of_birth ? $user->date_of_birth->format('d M Y') : 'Not set' ?>
            </p>
        </div>

        <div style="margin-bottom: 2rem;">
            <label class="profile-label">Gender</label>
            <p class="profile-value">
                <?= h(ucfirst($user->gender ?: 'Not set')) ?>
            </p>
        </div>

        <!-- Actions -->
        <div class="form-actions">
            <?= $this->Html->link(__('EDIT PROFILE'), ['action' => 'edit', $user->id], ['class' => 'button']) ?>
            <?= $this->Html->link(__('BACK'), ['action' => 'index'], ['class' => 'button button-outline']) ?>
        </div>
    </div>
</div>
