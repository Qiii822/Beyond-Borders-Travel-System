<div class="admin-dashboard-page">

        <div style="margin-bottom: 1.5rem;">
            <?= $this->Html->link('← Back to Admin Panel', ['controller' => 'Admin', 'action' => 'dashboard'], ['class' => 'back-link']) ?>
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 0.75rem;">
                <div>
                    <h1 style="margin: 0; color: #0B1F3B;">Site Content</h1>
                    <p style="color: #6b7280; margin: 0.25rem 0 0;">View, update and maintain site data.</p>
                </div>
            </div>
        </div>

        <div class="admin-dashboard-grid">
            <div class="admin-card">
                <h2>Manage Flights</h2>
                <p>View, update and maintain flights.</p>
                <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'index']) ?>" class="primary-btn">
                    Manage
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Airlines</h2>
                <p>View, update and maintain airlines.</p>
                <a href="<?= $this->Url->build(['controller' => 'Airlines', 'action' => 'index']) ?>" class="primary-btn">
                    Manage
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Airports</h2>
                <p>View, update and maintain airports.</p>
                <a href="<?= $this->Url->build(['controller' => 'Airports', 'action' => 'index']) ?>" class="primary-btn">
                    Manage
                </a>
            </div>

            <div class="admin-card">
                <h2>Manage Hotels</h2>
                <p>View, update and maintain hotels.</p>
                <a href="<?= $this->Url->build(['controller' => 'Hotels', 'action' => 'index']) ?>" class="primary-btn">
                    Manage
                </a>
            </div>

            <div class="admin-card">
                <h2>Site Settings</h2>
                <p>Edit home page content.</p>
                <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'siteSettings']) ?>" class="primary-btn">
                    Manage
                </a>
            </div>
        </div>
    </div>
</div>
