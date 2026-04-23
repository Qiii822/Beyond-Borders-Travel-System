<?php
/**
 * @var \App\View\AppView $this
 * @var string $message
 * @var string $url
 */
use Cake\Core\Configure;

$this->setLayout('error');
if (Configure::read('debug')) :
    $this->setLayout('dev_error');
    $this->assign('title', $message);
    $this->assign('templateName', 'error400.php');
    $this->start('file');
    echo $this->element('auto_table_warning');
    $this->end();
endif;
?>

<h2><?= h('Error 404 - Page Not Found') ?></h2>
<p class="error">
    The page you are looking for — <strong><?= h($url) ?></strong> — could not be found.
    It may have been moved, deleted, or the URL may be incorrect.
</p>
<a href="<?= $this->Url->build('/') ?>">Return to Home</a>