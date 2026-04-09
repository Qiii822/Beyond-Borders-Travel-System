<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

use Cake\Core\Configure;

$this->layout = 'login';
$this->assign('title', 'Register new user');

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
<div class="container register">
    <div class="users form content">

        <?= $this->Form->create($user) ?>

        <fieldset>
            <legend>Register new user</legend>

            <?= $this->Flash->render() ?>

            <?= $this->Form->control('email'); ?>
            <div class="row">
                <?= $this->Form->control('date_of_birth', [
                    'type' => 'date',
                    'label' => 'Date of Birth'
                ]); ?>
            </div>

            <div class="row">
                <?= $this->Form->control('gender', [
                    'type' => 'select',
                    'options' => [
                        'male' => 'Male',
                        'female' => 'Female',
                        'prefer not to say' => 'Prefer not to say'
                    ],
                    'empty' => 'Select Gender',
                    'label' => 'Gender'
                ]); ?>
            </div>

            <div class="row">
                <?= $this->Form->control('phone_number', [
                    'label' => 'Phone Number'
                ]); ?>
            </div>

            <?= $this->Form->control('date_of_birth', [
                'type' => 'date',
                'label' => 'Date of Birth'
            ]) ?>

            <?= $this->Form->control('gender', [
                'type' => 'select',
                'options' => [
                    'male' => 'Male',
                    'female' => 'Female',
                    'prefer not to say' => 'Prefer not to say'
                ],
                'label' => 'Gender'
            ]) ?>

            <?= $this->Form->control('phone_number', [
                'label' => 'Phone Number'
            ]) ?>

            <div class="row">
                <?= $this->Form->control('first_name', ['templateVars' => ['container_class' => 'column']]); ?>
                <?= $this->Form->control('last_name', ['templateVars' => ['container_class' => 'column']]); ?>
            </div>

            <div class="row">
                <?php
                echo $this->Form->control('password', [
                    'value' => '',  // Ensure password is not sending back to the client side
                    'templateVars' => ['container_class' => 'column']
                ]);
                // Validate password by repeating it
                echo $this->Form->control('password_confirm', [
                    'type' => 'password',
                    'value' => '',  // Ensure password is not sending back to the client side
                    'label' => 'Retype Password',
                    'templateVars' => ['container_class' => 'column']
                ]);
                ?>
            </div>

            <?= $this->Form->control('avatar', ['type' => 'file']); ?>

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

        <?= $this->Form->button('Register') ?>
        <?= $this->Html->link('Back to login', ['controller' => 'Auth', 'action' => 'login'], ['class' => 'button button-outline float-right']) ?>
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
