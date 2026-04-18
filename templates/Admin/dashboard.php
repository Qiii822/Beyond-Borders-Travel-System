<div class="admin-dashboard-page">
    <div class="admin-dashboard-wrapper">
        <div class="admin-dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Manage enquiries and user accounts from one place.</p>
        </div>

        <div class="admin-dashboard-grid">
            <div class="admin-card">
                <h2>Manage Enquiries</h2>
                <p>View customer enquiries, check messages, and manage enquiry records.</p>
                <a href="<?= $this->Url->build(['controller' => 'Enquiries', 'action' => 'index']) ?>" class="primary-btn">
                    Open Enquiries
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Users</h2>
                <p>View user details, manage accounts, and maintain user information.</p>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>" class="secondary-btn">
                    Open Users
                </a>
            </div>
        </div>
    </div>
</div>
