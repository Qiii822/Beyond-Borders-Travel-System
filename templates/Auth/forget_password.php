<?php
/**
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;

$this->layout = 'login';
$this->assign('title', 'Forget Password');

// Load CF Turnstile captcha JS library
$this->Html->script('https://challenges.cloudflare.com/turnstile/v0/api.js', [
    'block' => true,
    'async' => true,
    'defer' => true,
]);
$this->Html->meta([
    'block' => true,
    'link' => 'https://challenges.cloudflare.com',
    'rel' => 'preconnect',
]);
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-4">Forgot Password</h2>

        <?= $this->Flash->render() ?>

        <p style="color: #6b7280; margin-bottom: 1.5rem;">
            Enter your email address registered with our system below to reset your password.
        </p>

        <?= $this->Form->create() ?>

        <div class="mb-4">
            <?= $this->Form->control('email', [
                'type' => 'email',
                'required' => true,
                'autofocus' => true,
                'label' => false,
                'class' => 'form-control',
                'placeholder' => 'Email address',
                'type' => 'email'
            ]) ?>
        </div>

        <div class="mb-4">
            <div class="cf-turnstile"
                 data-size="flexible"
                 data-theme="light"
                 data-callback="turnstileOnSuccess"
                 data-error-callback="turnstileOnError"
                 data-expired-callback="turnstileOnExpired"
                 data-timeout-callback="turnstileOnTimeout"
                 data-sitekey="<?= Configure::read('Captcha.turnstile.siteKey') ?>"
            ></div>
            <blockquote id="turnstile-message" class="text-danger small mt-2" style="display:none"></blockquote>
        </div>

        <div class="d-grid mb-3">
            <?= $this->Form->button('Send verification email', ['class' => 'btn btn-primary btn-lg action-button', 'disabled' => true]) ?>
        </div>

        <?= $this->Form->end() ?>

        <hr>

        <?= $this->Html->link('Back to login', ['controller' => 'Auth', 'action' => 'login'], ['class' => 'btn btn-outline']) ?>
    </div>
</div>

<script>
    // Callbacks for Turnstile. Submit button is disabled until Turnstile passes.
    var turnstileMessageBlock = document.querySelector('#turnstile-message');
    var actionButton = document.querySelector('button.action-button');

    function turnstileOnSuccess(token) {
        turnstileMessageBlock.style.display = 'none';
        actionButton.removeAttribute('disabled');
    }

    function turnstileOnError(errorCode) {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge error. Please refresh the webpage and try again.";
        actionButton.setAttribute('disabled', '');
    }

    function turnstileOnExpired() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge token expired. Please validate again.";
        actionButton.setAttribute('disabled', '');
    }

    function turnstileOnTimeout() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge timed out. Please validate again.";
        actionButton.setAttribute('disabled', '');
    }
</script>
