<!-- Curated Packages -->
<?php if (!empty($packages)): ?>
    <section class="home-section home-section-alt">
        <div class="home-container">
            <div style="margin-bottom: 1.5rem;">
                <?= $this->Html->link(
                    '← Back to Home',
                    ['controller' => 'Pages', 'action' => 'display', 'home'],
                    [
                        'style' => '
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                color: #2563eb;
                text-decoration: none;
                font-weight: 600;
                font-size: 0.95rem;
            '
                    ]
                ) ?>
            </div>
            <div class="home-section-header">
                <span class="home-topper">✈ Curated Collections</span>
                <h2 class="home-section-title">Featured Travel Packages</h2>
                <p class="home-section-text">Explore our handpicked travel packages combining flights, accommodation, and extras all in one booking.</p>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                <?php foreach ($packages as $package): ?>
                    <div style="background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.25s, box-shadow 0.25s; display: flex; flex-direction: column;">
                        <!-- Package Image -->
                        <div style="height: 200px; overflow: hidden; position: relative;">
                            <?php if (!empty($package->image_path)): ?>
                                <img src="<?= $this->Url->build('/' . h($package->image_path)) ?>"
                                    alt="<?= h($package->name) ?>"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div style="height: 200px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                        display: flex; align-items: center; justify-content: center;
                        color: white; font-size: 3rem;">
                                    ✈
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Package Content -->
                        <div style="padding: 1.5rem; flex: 1; display: flex; flex-direction: column;">
                            <h3 style="margin: 0 0 0.5rem; color: #0B1F3B; font-size: 1.2rem; font-weight: 700;"><?= h($package->name) ?></h3>

                            <p style="color: #6b7280; font-size: 0.95rem; margin: 0 0 1rem; flex-grow: 1; line-height: 1.5;">
                                <?= h(mb_strimwidth($package->description ?: '', 0, 100, '...')) ?>
                            </p>

                            <!-- Package Highlights -->
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; margin: 1rem 0; padding: 1rem 0; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; font-size: 0.85rem;">
                                <div style="text-align: center;">
                                    <div style="color: #667eea; font-weight: 700;"><?= count($package->package_flights ?? []) ?></div>
                                    <div style="color: #9ca3af;">Flight<?= (count($package->package_flights ?? []) !== 1) ? 's' : '' ?></div>
                                </div>
                                <div style="text-align: center; border-left: 1px solid #e5e7eb; border-right: 1px solid #e5e7eb;">
                                    <div style="color: #667eea; font-weight: 700;"><?= count($package->package_hotels ?? []) ?></div>
                                    <div style="color: #9ca3af;">Hotel<?= (count($package->package_hotels ?? []) !== 1) ? 's' : '' ?></div>
                                </div>
                                <div style="text-align: center;">
                                    <div style="color: #667eea; font-weight: 700;"><?= count($package->package_items ?? []) ?></div>
                                    <div style="color: #9ca3af;">Extra<?= (count($package->package_items ?? []) !== 1) ? 's' : '' ?></div>
                                </div>
                            </div>

                            <!-- Price and CTA -->
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem;">
                                <div>
                                    <div style="color: #9ca3af; font-size: 0.85rem;">Starting from</div>
                                    <div style="color: #0B1F3B; font-weight: 700; font-size: 1.3rem;">$<?= $this->Number->format($package->base_price, ['places' => 2]) ?></div>
                                </div>
                                <?= $this->Html->link(
                                    'View',
                                    ['controller' => 'Packages', 'action' => 'view', $package->id],
                                    ['style' => 'background: #667eea; color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: background 0.25s;']
                                ) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>


        </div>
    </section>
<?php endif; ?>
