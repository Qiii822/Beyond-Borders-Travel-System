<?php
// Template/Flights/information.php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight $selectedOutboundFlight
 * @var \App\Model\Entity\Flight|null $selectedReturnFlight
 * @var bool $roundTrip
 * @var string $trip_type
 * @var string $passengers
 * @var string $selectedOutboundId
 * @var string $selectedReturnId
 * @var array|null $loggedInUser
 */

use Cake\Core\Configure;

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

// Pass PHP data to the external JS file via a single inline block.
// The JS file itself contains no PHP and can be cached/minified normally.
// $loggedInUser is cast to object|null — null is handled gracefully in the JS.
$this->Html->scriptBlock(
    'var userAccountData = ' . json_encode($loggedInUser ?? null) . ';',
    ['block' => true]
);

$this->Html->script('information', ['block' => true]);
?>

<section class="flight-search-results py-4">
    <div class="container">

        <?= $this->element('progress_stepper', [
            'currentStep' => 4,
            'roundTrip' => $roundTrip ?? false,
        ]) ?>

        <h1 class="mb-4 flight-step-heading">Traveller Information</h1>

        <?= $this->Form->create(null, [
            'url' => ['controller' => 'FlightEnquiries', 'action' => 'submitFromSession'],
            'method' => 'post',
            'class' => 'needs-validation',
            'id' => 'information-form',
        ]) ?>

        <!-- Lead Traveller -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Lead Traveller Information</h5>
            </div>
            <div class="card-body">

                <?php if (!empty($loggedInUser)): ?>
                <div class="mb-4 p-3 bg-light border rounded">
                    <div class="form-check">
                        <?= $this->Form->checkbox('autofill_account', [
                            'id' => 'autofill-account',
                            'class' => 'form-check-input',
                            'value' => '1',
                        ]) ?>
                        <label class="form-check-label" for="autofill-account">
                            Autofill from my account
                        </label>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $this->Form->control('first_name', [
                            'label' => 'First Name',
                            'class' => 'form-control',
                            'required' => true,
                            'maxlength' => 50,
                            'pattern' => '[A-Za-zÀ-ÿ\s]+',
                            'title' => 'Numbers and special characters are not allowed',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('last_name', [
                            'label' => 'Last Name',
                            'class' => 'form-control',
                            'required' => true,
                            'maxlength' => 50,
                            'pattern' => '[A-Za-zÀ-ÿ\s]+',
                            'title' => 'Numbers and special characters are not allowed',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('email', [
                            'label' => 'Email Address',
                            'class' => 'form-control',
                            'type' => 'email',
                            'required' => true,
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('phone', [
                            'label' => 'Phone Number',
                            'type' => 'tel',
                            'class' => 'form-control',
                            'required' => true,
                            'maxlength' => 10,
                            'pattern' => '^0[2-478][0-9]{8}$',
                            'title' => 'Please enter a 10 digit Australian phone number without spaces.',
                            'placeholder' => '0212345678',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('date_of_birth', [
                            'type' => 'date',
                            'label' => 'Date of Birth',
                            'class' => 'form-control',
                            'required' => true,
                            'max' => date('Y-m-d'),
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('gender', [
                            'label' => 'Gender',
                            'type' => 'select',
                            'options' => [
                                '' => '-- Select --',
                                'male' => 'Male',
                                'female' => 'Female',
                                'prefer not to say' => 'Prefer not to say',
                            ],
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional passengers (index starts at 1 to match POST array keys) -->
        <?php for ($i = 1; $i < (int)$passengers; $i++): ?>
        <div class="card mb-4 shadow-sm passenger-card">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">
                    Additional Traveller <?= $i + 1 ?> Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $this->Form->control("passengers.{$i}.first_name", [
                            'label' => 'First Name',
                            'type' => 'text',
                            'class' => 'form-control',
                            'required' => true,
                            'maxlength' => 50,
                            'pattern' => '[A-Za-zÀ-ÿ\s]+',
                            'title' => 'Numbers and special characters are not allowed',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("passengers.{$i}.last_name", [
                            'label' => 'Last Name',
                            'type' => 'text',
                            'class' => 'form-control',
                            'required' => true,
                            'maxlength' => 50,
                            'pattern' => '[A-Za-zÀ-ÿ\s]+',
                            'title' => 'Numbers and special characters are not allowed',
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("passengers.{$i}.date_of_birth", [
                            'label' => 'Date of Birth',
                            'type' => 'date',
                            'class' => 'form-control',
                            'required' => true,
                            'max' => date('Y-m-d'),
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("passengers.{$i}.gender", [
                            'label' => 'Gender',
                            'type' => 'select',
                            'options' => [
                                // Empty default prevents silent male selection
                                '' => '-- Select --',
                                'male' => 'Male',
                                'female' => 'Female',
                                'prefer not to say' => 'Prefer not to say',
                            ],
                            'class' => 'form-control',
                            'required' => true,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endfor; ?>

        <!-- Special requests -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <?= $this->Form->control('special_requests', [
                        'label' => ['text' => 'Special Requests or Comments', 'class' => 'form-label flight-section-heading'],
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 4,
                        'maxlength' => 500,
                        'placeholder' => 'Any special requests, dietary requirements, or additional information...',
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label flight-section-heading">Security Verification</label>
                    <div class="cf-turnstile"
                         data-theme="light"
                         data-sitekey="<?= Configure::read('Captcha.turnstile.siteKey') ?>"
                         data-callback="turnstileOnSuccess"
                         data-error-callback="turnstileOnError"
                         data-expired-callback="turnstileOnExpired"
                         data-timeout-callback="turnstileOnTimeout">
                    </div>
                    <small id="turnstile-message" class="text-danger d-block mt-2"></small>
                </div>
            </div>
        </div>

        <!-- Submit bar -->
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label">Ready to send your enquiry?</span>
                <span class="confirm-total__sub">Review your details above before submitting</span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build([
                        'controller' => 'Flights',
                        'action' => 'confirm',
                        '?' => [
                            'selected_outbound' => $selectedOutboundFlight->id,
                            'selected_return' => $selectedReturnFlight?->id,
                        ],
                    ]) ?>" class="confirm-total__btn">
                        &larr; Back to Review
                    </a>
                    <?= $this->Form->button('Send Enquiry', [
                        'type' => 'submit',
                        'class' => 'confirm-total__btn confirm-total__btn--primary',
                        'disabled' => true,
                        'id' => 'submit-button',
                    ]) ?>
                </div>
            </div>
        </div>

        <?= $this->Form->end() ?>
    </div>
</section>