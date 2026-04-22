<?php
/**
 * @var \App\View\AppView $this
 */

use Cake\Core\Configure;

$debug = Configure::read('debug');

$this->layout = 'login';
$this->assign('title', 'Login');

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
        <h2 class="card-title mb-4">Login</h2>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create() ?>

        <div class="mb-3">
            <?= $this->Form->control('email', [
                'type' => 'email',
                'required' => true,
                'autofocus' => true,
                'label' => ['class' => 'form-label'],
                'class' => 'form-control',
                'type' => 'email',
                'value' => $debug ? 'test@example.com' : '',
            ]) ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div style="position: relative;">
                <?= $this->Form->control('password', [
                    'type' => 'password',
                    'required' => true,
                    'label' => false,
                    'id' => 'password',
                    'class' => 'form-control password-input',
                    'value' => $debug ? 'password' : '',
                    'style' => 'padding-right: 3rem;',
                ]) ?>
                <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
            </div>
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
            <?= $this->Form->button('Login', ['class' => 'btn btn-primary btn-lg action-button', 'disabled' => true]) ?>
        </div>

        <div class="d-flex justify-content-between">
            <?= $this->Html->link('Forgot password?', [
                'controller' => 'Auth',
                'action' => 'forgetPassword',
            ], ['class' => 'btn btn-link']) ?>
            <?= $this->Html->link('Register new user', [
                'controller' => 'Auth',
                'action' => 'register',
            ], ['class' => 'btn btn-link']) ?>
        </div>

        <div class="mt-3 text-center">
            <?= $this->Html->link('Go to Homepage', '/', ['class' => 'text-decoration-none']) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>

<script>
    // Callbacks for Turnstile. Login button is disabled until Turnstile passes.
    var turnstileMessageBlock = document.querySelector('#turnstile-message');
    var actionButton = document.querySelector('button.action-button');

    function turnstileOnSuccess(token) {
        turnstileMessageBlock.style.display = 'none';
        actionButton.removeAttribute('disabled');
    }

    function turnstileOnError(errorCode) {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge error. Please refresh the webpage and try again.";
        actionButton.setAttribute('disabled');
    }

    function turnstileOnExpired() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge token expired. Please validate again.";
        actionButton.setAttribute('disabled');
    }

    function turnstileOnTimeout() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge timed out. Please validate again.";
        actionButton.setAttribute('disabled');
    }
</script>
