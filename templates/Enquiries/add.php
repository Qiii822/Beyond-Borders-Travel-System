<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */

use Cake\Core\Configure;

// Turnstile script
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

<div class="contact-page  py-5">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-12 col-md-8 col-lg-6">

                <div class="card shadow-sm border-0 rounded-4">

                    <div class="card-body p-4 p-md-5">

                        <h1 class="h3 mb-4 text-center">Contact Us</h1>

                        <?= $this->Flash->render() ?>

                        <?= $this->Form->create($enquiry) ?>

                        <div class="mb-3">
                            <?= $this->Form->control('first_name', ['label' => 'First Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
                        </div>

                        <div class="mb-3">
                            <?= $this->Form->control('last_name', ['label' => 'Last Name', 'class' => 'form-control', 'required' => true, 'maxlength' => 50, 'pattern' => '[A-Za-zÀ-ÿ\s]+', 'title' => 'Numbers and special characters are not allowed']) ?>
                        </div>

                        <div class="mb-3">
                            <?= $this->Form->control('email', ['label' => 'Email Address', 'class' => 'form-control', 'type' => 'email', 'required' => true])?>
                        </div>

                        <div class="mb-3">
                            <?= $this->Form->control('message', [
                                'label' => 'Message',
                                'class' => 'form-control',
                                'maxlength' => 300,
                                'rows' => 4
                            ]) ?>
                        </div>

                        <div class="mb-3">

                            <div class="cf-turnstile"
                                 data-theme="light"
                                 data-callback="turnstileOnSuccess"
                                 data-error-callback="turnstileOnError"
                                 data-expired-callback="turnstileOnExpired"
                                 data-timeout-callback="turnstileOnTimeout"
                                 data-sitekey="<?= Configure::read('Captcha.turnstile.siteKey') ?>">
                            </div>

                            <small id="turnstile-message" class="text-danger d-block mt-2" style="display:none"></small>

                        </div>

                        <div class="d-grid">

                            <?= $this->Form->button(__('Submit'), [
                                'class' => 'btn btn-primary btn-lg action-button',
                                'disabled' => true
                            ]) ?>

                        </div>

                        <?= $this->Form->end() ?>

                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
    var turnstileMessageBlock = document.querySelector('#turnstile-message');
    var actionButton = document.querySelector('button.action-button');

    function turnstileOnSuccess(token) {
        turnstileMessageBlock.style.display = 'none';
        actionButton.removeAttribute('disabled');
    }

    function turnstileOnError() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge error. Please refresh and try again.";
        actionButton.setAttribute('disabled', true);
    }

    function turnstileOnExpired() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge expired. Please validate again.";
        actionButton.setAttribute('disabled', true);
    }

    function turnstileOnTimeout() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge timed out. Please try again.";
        actionButton.setAttribute('disabled', true);
    }
</script>
