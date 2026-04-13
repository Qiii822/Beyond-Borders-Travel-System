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

<div class="container register-page">
    <div class="users form content">
        <?= $this->Form->create($user, ['type' => 'file']) ?>
        <fieldset>
            <legend>Registration Form</legend>
            <p class="register-subtitle">Create your account by filling in the details below.</p>

            <?= $this->Flash->render() ?>

            <?= $this->Form->control('email', ['label' => 'Email Address']) ?>
            <?= $this->Form->control('first_name', ['label' => 'First Name']) ?>
            <?= $this->Form->control('last_name', ['label' => 'Last Name']) ?>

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
                'empty' => 'Select Gender',
                'label' => 'Gender'
            ]) ?>

            <?= $this->Form->control('phone_number', [
                'label' => 'Phone Number'
            ]) ?>

            <?= $this->Form->control('password', [
                'label' => 'Password',
                'value' => ''
            ]) ?>

            <?= $this->Form->control('password_confirm', [
                'type' => 'password',
                'label' => 'Retype Password',
                'value' => ''
            ]) ?>

            <?= $this->Form->control('avatar', [
                'type' => 'file',
                'label' => 'Profile Image'
            ]) ?>

            <div class="form-actions">
                <?= $this->Form->button('REGISTER', ['class' => 'action-button']) ?>
                <?= $this->Html->link(
                    'BACK TO LOGIN',
                    ['controller' => 'Auth', 'action' => 'login'],
                    ['class' => 'button button-outline']
                ) ?>
            </div>
        </fieldset>
        <?= $this->Form->end() ?>
    </div>
</div>

<script>
    var turnstileMessageBlock = document.querySelector('#turnstile-message');
    var actionButton = document.querySelector('button.action-button');

    function turnstileOnSuccess(token) {
        if (turnstileMessageBlock) {
            turnstileMessageBlock.style.display = 'none';
        }
        if (actionButton) {
            actionButton.removeAttribute('disabled');
        }
    }

    function turnstileOnError(errorCode) {
        if (turnstileMessageBlock) {
            turnstileMessageBlock.style.display = 'block';
            turnstileMessageBlock.innerText = "Challenge error. Please refresh the webpage and try again.";
        }
        if (actionButton) {
            actionButton.setAttribute('disabled', 'disabled');
        }
    }

    function turnstileOnExpired() {
        if (turnstileMessageBlock) {
            turnstileMessageBlock.style.display = 'block';
            turnstileMessageBlock.innerText = "Challenge token expired. Please validate again.";
        }
        if (actionButton) {
            actionButton.setAttribute('disabled', 'disabled');
        }
    }

    function turnstileOnTimeout() {
        if (turnstileMessageBlock) {
            turnstileMessageBlock.style.display = 'block';
            turnstileMessageBlock.innerText = "Challenge timed out. Please validate again.";
        }
        if (actionButton) {
            actionButton.setAttribute('disabled', 'disabled');
        }
    }
</script>
