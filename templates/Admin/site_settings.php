<div class="admin-table-page">
    <div style="margin-bottom: 1.5rem;">
        <?= $this->Html->link('← Back to Admin Panel', ['action' => 'dashboard'], ['class' => 'back-link']) ?>
        <h1 style="margin: 0.75rem 0 0; color: #0B1F3B;">Site Settings</h1>
        <p style="color: #6b7280; margin: 0.25rem 0 0;">Edit your site name, hero text and hero image.</p>
    </div>

    <?= $this->Form->create(null, ['type' => 'file', 'url' => ['action' => 'siteSettings']]) ?>

    <div class="admin-table-card" style="padding: 2rem; max-width: 700px;">

        <div style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; color: #0B1F3B; display: block; margin-bottom: 0.5rem;">Site Name</label>
            <input type="text" name="site_name" class="form-control"
                   value="<?= h($blocks['site_name']->value ?? 'Beyond Borders Travel') ?>">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; color: #0B1F3B; display: block; margin-bottom: 0.5rem;">Hero Title</label>
            <input type="text" name="hero_title" class="form-control"
                   value="<?= h($blocks['hero_title']->value ?? 'Your Next Journey Awaits') ?>">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; color: #0B1F3B; display: block; margin-bottom: 0.5rem;">Hero Subtitle</label>
            <input type="text" name="hero_subtitle" class="form-control"
                   value="<?= h($blocks['hero_subtitle']->value ?? 'Discover premium flights and curated travel experiences.') ?>">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; color: #0B1F3B; display: block; margin-bottom: 0.5rem;">Logo Image</label>
            <img src="/img/logo.png?<?= time() ?>" style="height: 40px; margin-bottom: 0.5rem; display: block;" alt="Current logo">
            <input type="file" name="logo_file" accept="image/*" class="form-control">
            <small style="color: #6b7280;">Upload a new logo (PNG, JPG, SVG). This will replace the current logo.</small>
        </div>
        <div style="margin-top: 2rem;">
            <button type="submit" class="button" style="padding: 10px 24px;">Save Settings</button>
        </div>
    </div>

    <?= $this->Form->end() ?>
</div>
