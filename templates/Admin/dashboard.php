<div class="admin-dashboard-page">
    <div class="admin-dashboard-wrapper">
        <div class="admin-dashboard-header">
            <h1>Admin Dashboard</h1>
            <p>Manage enquiries and user accounts from one place.</p>
        </div>

        <div class="admin-dashboard-grid">
            <div class="admin-card">
                <h2>Manage General Enquiries</h2>
                <p>View customer enquiries, check messages, and manage enquiry records.</p>
                <a href="<?= $this->Url->build(['controller' => 'Enquiries', 'action' => 'index']) ?>" class="primary-btn">
                    Open General Enquiries
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Flight Bookings</h2>
                <p>View flight bookings, passenger details, and manage booking enquiries.</p>
                <a href="<?= $this->Url->build(['controller' => 'FlightBookings', 'action' => 'index']) ?>" class="primary-btn">
                    Open Flight Bookings
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Hotel Bookings</h2>
                <p>View hotel bookings, guest details, and manage booking requests.</p>
                <a href="<?= $this->Url->build(['controller' => 'HotelBookings', 'action' => 'index']) ?>" class="primary-btn">
                    Open Hotel Bookings
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Users</h2>
                <p>View user details, manage accounts, and maintain user information.</p>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'index']) ?>" class="primary-btn">
                    Open Users
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Site Content</h2>
                <p>Manage website content, settings,
                    and home page details.</p>
                <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'content']) ?>" class="primary-btn">
                    Content Dashboard
                </a>
            </div>

        </div>
    </div>
</div>
