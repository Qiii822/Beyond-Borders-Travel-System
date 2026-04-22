<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

use Cake\Core\Configure;

$this->layout = 'login';
$this->assign('title', 'Register new user');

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

<div class="card shadow-sm" style="max-width: 700px; margin: 0 auto;">
    <div class="card-body p-4">
        <h2 class="card-title mb-1">Registration Form</h2>
        <p style="color: #6b7280; margin-bottom: 1.5rem;">Create your account by filling in the details below.</p>

        <?= $this->Flash->render() ?>

        <?= $this->Form->create($user, ['type' => 'file']) ?>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0 1.5rem;">

            <div class="mb-3">
                <?= $this->Form->control('email', ['label' => 'Email Address', 'class' => 'form-control', 'type' => 'email', 'required' => true])?>
            </div>
            <div class="mb-3">
                <?= $this->Form->control('phone_number', ['label' => 'Phone Number', 'type' => 'tel', 'class' => 'form-control', 'required' => true, 'maxlength' => 10,'pattern' => '^0[2-4,7-8]\d{8}$','title' => 'Please enter a 10 digit Australian phone number without spaces.']) ?>
            </div>
            <div class="mb-3">
                <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
            </div>
            <div class="mb-3">
                <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
            </div>
            <div class="mb-3">
                <?= $this->Form->control('date_of_birth', ['type' => 'date', 'label' => 'Date of Birth', 'class' => 'form-control', 'required' => true, 'max' => date('Y-m-d', strtotime('-18 years'))]) ?>
            </div>
            <div class="mb-3">
                <?= $this->Form->control('gender', [
                    'type' => 'select',
                    'options' => [
                        'male' => 'Male',
                        'female' => 'Female',
                        'prefer not to say' => 'Prefer not to say'
                    ],
                    'empty' => 'Select Gender',
                    'label' => 'Gender',
                    'class' => 'form-control',
                    'required' => true
                ]) ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <div style="position: relative;">
                    <?= $this->Form->control('password', [
                        'label' => false,
                        'id' => 'password',
                        'class' => 'form-control password-input',
                        'value' => '',
                        'style' => 'padding-right: 3rem;',
                    ]) ?>
                    <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password-confirm">Retype Password</label>
                <div style="position: relative;">
                    <?= $this->Form->control('password_confirm', [
                        'type' => 'password',
                        'label' => false,
                        'id' => 'password-confirm',
                        'class' => 'form-control password-input',
                        'value' => '',
                        'style' => 'padding-right: 3rem;',
                    ]) ?>
                    <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
                </div>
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

        <div class="form-actions">
            <?= $this->Form->button('Register', ['class' => 'button action-button', 'disabled' => true]) ?>
            <?= $this->Html->link('Back to login', ['controller' => 'Auth', 'action' => 'login'], ['class' => 'button button-outline']) ?>
        </div>

        <?= $this->Form->end() ?>
    </div>
</div>

<script>
    // Callbacks for Turnstile. Register button is disabled until Turnstile passes.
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
