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
        Travel Borders Australia
        <?= $cakeDescription ?>:
    </title>
    <?= $this->Html->meta('icon') ?>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts CSS -->
    <?= $this->Html->css('fonts') ?>

    <!-- Custom CSS -->
    <?= $this->Html->css(['cake', 'style', 'home', 'nav', 'flight-search', 'flight-cards']) ?>


    <?= $this->fetch('meta') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <?= $this->element('navigation') ?>

    <main class="main">

        <?= $this->fetch('hero') ?>

        <div class="page-content container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>

    </main>
    <footer>
    </footer>

    <?= $this->Html->script('nav') ?>
    <?= $this->Html->script('flight-search') ?>
    <?= $this->Html->script('password-toggle') ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
