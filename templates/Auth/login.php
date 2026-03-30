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
<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">
            <div class="users form content">

                <?= $this->Form->create() ?>

                <fieldset>

                    <legend>Login</legend>

                    <?= $this->Flash->render() ?>

                    <?php
                    /*
                     * NOTE: regarding 'value' config in the login page form controls
                     * In this demo the email and password fields will be filled by demo account
                     * credentials when debug mode is on. You should NOT do that in your production
                     * systems. Also it's a good practice to clear (set password value to empty)
                     * in the view so when an error occurred with form validation, the password
                     * values are always cleared.
                     */
                    echo $this->Form->control('email', [
                        'type' => 'email',
                        'required' => true,
                        'autofocus' => true,
                        'value' => $debug ? "test@example.com" : "",
                    ]);
                    echo $this->Form->control('password', [
                        'type' => 'password',
                        'required' => true,
                        'value' => $debug ? 'password' : '',
                    ]);
                    ?>
                    <?php
                    // Setup Turnstile Widget:
                    // https://developers.cloudflare.com/turnstile/get-started/client-side-rendering/
                    // There is also a blockquote message to show error status of turnstile
                    ?>
                    <div class="cf-turnstile"
                         data-size="flexible"
                         data-theme="light"
                         data-callback="turnstileOnSuccess"
                         data-error-callback="turnstileOnError"
                         data-expired-callback="turnstileOnExpired"
                         data-timeout-callback="turnstileOnTimeout"
                         data-sitekey="<?= Configure::read('Captcha.turnstile.siteKey') ?>"
                    ></div>
                    <blockquote id="turnstile-message" style="display:none"></blockquote>
                </fieldset>
                </fieldset>

                <?= $this->Form->button('Login', ['class' => 'action-button', 'disabled' => true]) ?>
                <?= $this->Html->link('Forgot password?', [
                    'controller' => 'Auth',
                    'action' => 'forgetPassword',
                ], ['class' => 'button button-outline']) ?>
                <?= $this->Form->end() ?>

                <hr class="hr-between-buttons">

                <?= $this->Html->link('Register new user', [
                    'controller' => 'Auth',
                    'action' => 'register',
                ], ['class' => 'button button-clear']) ?>
                <?= $this->Html->link('Go to Homepage', '/', ['class' => 'button button-clear']) ?>
            </div>
        </div>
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
