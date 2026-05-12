<?php
$identity = $this->Identity ?? null;
$loggedIn = $identity?->isLoggedIn();
$userRole = $loggedIn ? $identity->get('roles') : null;

$contentBlocks = \Cake\ORM\TableRegistry::getTableLocator()->get('ContentBlocks.ContentBlocks');
$siteNameBlock = $contentBlocks->find()->where(['slug' => 'site_name'])->first();
$siteName = $siteNameBlock->value ?? 'Beyond Borders Travel';
?>
<header id="cs-navigation">
    <div class="cs-container">
        <!--Nav Logo-->
        <a href="<?= $this->Url->build('/') ?>" class="cs-logo site-brand" aria-label="Return to Travel Borders Home page">
            <?= $this->Html->image('logo.png', [
                'alt' => 'Beyond Borders Travel Logo',
                'class' => 'site-logo'
            ]) ?>
            <span><?= h($siteName) ?></span>
        </a>
        <!--Navigation List-->
        <nav class="cs-nav" aria-label="main navigation">
            <!--Mobile Nav Toggle-->
            <button class="cs-toggle" id="mobile-menu-toggle" aria-expanded="false" aria-controls="cs-ul-wrapper" aria-label="mobile menu toggle" aria-haspopup="menu">
                <span class="cs-box" aria-hidden="true">
                    <span class="cs-line cs-line1"></span>
                    <span class="cs-line cs-line2"></span>
                    <span class="cs-line cs-line3"></span>
                </span>
            </button>
            <div class="cs-ul-wrapper" id="cs-ul-wrapper">
                <ul class="cs-ul">
                    <li class="cs-li">
                        <a href="<?= $this->Url->build('/') ?>" class="cs-li-link">
                            Home
                        </a>
                    </li>
                    <li class="cs-li">
                        <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'search']) ?>" class="cs-li-link">
                            Flights
                        </a>
                    </li>
                    <li class="cs-li">
                        <a href="<?= $this->Url->build(['controller' => 'Hotels', 'action' => 'search']) ?>" class="cs-li-link">
                            Hotels
                        </a>
                    </li>
                    <li class="cs-li">
                        <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'about']) ?>" class="cs-li-link">
                            About
                        </a>
                    </li>
                    <?php if ($loggedIn): ?>
                        <?php if ($userRole === 'admin'): ?>
                            <li class="cs-li">
                                <a href="<?= $this->Url->build(['controller' => 'Admin', 'action' => 'dashboard']) ?>" class="cs-li-link">
                                    Admin Panel
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="cs-li">
                            <a href="<?= $this->Url->build('/account') ?>" class="cs-li-link">
                                <?php
                                $navUser = \Cake\ORM\TableRegistry::getTableLocator()->get('Users')->get($identity->get('id'));
                                if (!empty($navUser->profile_photo)):
                                    ?>
                                    <img src="<?= h($navUser->profile_photo) ?>" style="width:28px;height:28px;border-radius:50%;object-fit:cover;vertical-align:middle;">
                                <?php else: ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" style="vertical-align:middle;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="cs-li">
                            <a href="<?= $this->Url->build('/logout') ?>" class="cs-li-link">
                                Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="cs-li">
                            <a href="<?= $this->Url->build('/login') ?>" class="cs-li-link">
                                Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>
        <a href="<?= $this->Url->build('/contact') ?>" class="cs-button-solid cs-nav-button">Contact Us</a>
        <!--Dark Mode toggle, uncomment button code if you want to enable a dark mode toggle-->
        <!--<button id="dark-mode-toggle" aria-label="dark mode toggle" aria-pressed="false">
            <svg class="cs-moon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 480 480" style="enable-background:new 0 0 480 480" xml:space="preserve" aria-hidden="true"><path d="M459.782 347.328c-4.288-5.28-11.488-7.232-17.824-4.96-17.76 6.368-37.024 9.632-57.312 9.632-97.056 0-176-78.976-176-176 0-58.4 28.832-112.768 77.12-145.472 5.472-3.712 8.096-10.4 6.624-16.832S285.638 2.4 279.078 1.44C271.59.352 264.134 0 256.646 0c-132.352 0-240 107.648-240 240s107.648 240 240 240c84 0 160.416-42.688 204.352-114.176 3.552-5.792 3.04-13.184-1.216-18.496z"/></svg>
            <img class="cs-sun" aria-hidden="true" src="https://csimg.nyc3.cdn.digitaloceanspaces.com/Icons%2Fsun.svg" decoding="async" alt="" width="15" height="15">
        </button>-->
    </div>
</header>
