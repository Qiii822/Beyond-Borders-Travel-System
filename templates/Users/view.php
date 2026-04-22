<div class="admin-table-page">
        <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Users', ['action' => 'index'], ['class' => 'back-link']) ?>
        <h1 style="margin: 0.75rem 0 0.25rem; color: #0B1F3B;">User Details</h1>
    </div>
    <div class="users form content">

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

        <div class="form-actions" style="justify-content: space-between; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                <?= $this->Html->link(__('EDIT PROFILE'), ['action' => 'edit', $user->id], ['class' => 'button']) ?>
            </div>
        </div>
    </div>
</div>
