<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'CakePHP: the rapid development php framework';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>:
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake', 'home', 'style']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
<nav class="top-nav">
    <div class="top-nav-title">
        <?= $this->Html->link('Travel Borders', ['controller' => 'Pages', 'action' => 'display', 'home']) ?>
    </div>

    <div class="top-nav-links">
        <?= $this->Html->link('Home', ['controller' => 'Pages', 'action' => 'display', 'home']) ?>
        <?php if (!$this->Identity->isLoggedIn() || $this->Identity->get('roles') !== 'admin'): ?>
            <?= $this->Html->link('Contact Us', ['controller' => 'Enquiries', 'action' => 'add']) ?>
        <?php endif; ?>

        <?php if ($this->Identity->isLoggedIn() && $this->Identity->get('roles') === 'admin'): ?>
            <?= $this->Html->link('Admin', ['controller' => 'Admin', 'action' => 'dashboard']) ?>
        <?php endif; ?>

        <?php if ($this->Identity->isLoggedIn()): ?>
            <?= $this->Html->link('Account', ['controller' => 'Users', 'action' => 'profile']) ?>
            <?= $this->Html->link('Logout', '/logout', ['class' => 'nav-button']) ?>
        <?php else: ?>
            <?= $this->Html->link('Log in', '/login', ['class' => 'nav-button']) ?>
        <?php endif; ?>
    </div>
</nav>
    <main class="main">
        <?= $this->fetch('hero') ?>

        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>
