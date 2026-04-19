<?php
use Cake\Core\Configure;

$appLocale = Configure::read('App.defaultLocale');
?>

<!DOCTYPE html>
<html lang="<?= h($appLocale) ?>">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        <?= $this->fetch('title') ?>
    </title>

    <?= $this->Html->meta('icon') ?>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Fonts -->
    <?= $this->Html->css('fonts') ?>

    <!-- Your main styles -->
    <?= $this->Html->css(['cake', 'style', 'nav']) ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
</head>

<body class="login-page ">

    <?= $this->element('navigation') ?>

    <main class="container d-flex align-items-start justify-content-center py-5" style="margin-top: 5rem;">

        <div class="w-100" style="max-width: 720px;">
            <?= $this->fetch('content') ?>
        </div>

    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



    <?= $this->Html->script('password-toggle') ?>

    <?= $this->fetch('script') ?>
</body>
</html>


