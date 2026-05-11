<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Hotel $hotel
 * @var string|null $checkIn
 * @var string|null $checkOut
 * @var int $guests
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

$this->Html->scriptBlock(
    'var userAccountData = ' . json_encode($loggedInUser ?? null) . ';',
    ['block' => true]
);
?>

<section class="hotel-information py-4">
    <div class="container">
        <?php
        $nights = 0;
        $totalPrice = 0;
        if (!empty($checkIn) && !empty($checkOut)) {
            $checkInDt = new DateTime($checkIn);
            $checkOutDt = new DateTime($checkOut);
            $nights = $checkOutDt->diff($checkInDt)->days;
            $totalPrice = $hotel->price_per_night * $nights * $guests;
        }
        ?>

        <?= $this->element('hotel_progress_stepper', ['currentStep' => 3]) ?>

        <h1 class="mb-4 flight-step-heading">Guest Information</h1>

        <?= $this->Form->create(null, [
            'url' => ['controller' => 'HotelBookings', 'action' => 'submitFromSession'],
            'method' => 'post',
            'class' => 'needs-validation',
            'id' => 'information-form',
        ]) ?>

        <!-- Hidden fields for booking context -->
        <?= $this->Form->hidden('hotel_id', ['value' => $hotel->id]) ?>
        <?= $this->Form->hidden('check_in', ['value' => $checkIn]) ?>
        <?= $this->Form->hidden('check_out', ['value' => $checkOut]) ?>
        <?= $this->Form->hidden('guests', ['value' => $guests]) ?>

        <!-- Primary Guest -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Guest Information</h5>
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
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('last_name', [
                            'label' => 'Last Name',
                            'class' => 'form-control',
                            'required' => true,
                            'maxlength' => 50,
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
                </div>
            </div>
        </div>

        <!-- Room Details -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Room Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $this->Form->control('room_type', [
                            'type' => 'text',
                            'label' => 'Preferred Room Type',
                            'class' => 'form-control',
                            'placeholder' => 'e.g., Double, Suite, Standard',
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Special Requests -->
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

        <!-- Security Verification -->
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

        <!-- Submit Bar -->
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label"><?= $this->Number->currency($totalPrice, 'AUD') ?></span>
                <span class="confirm-total__sub">Ready to submit your booking request?</span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build([
                        'controller' => 'Hotels',
                        'action' => 'confirm',
                        $hotel->id,
                        '?' => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests]
                    ]) ?>" class="confirm-total__btn">
                        &larr; Back to Review
                    </a>
                    <?= $this->Form->button('Submit Booking Request', [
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

<script>
// Turnstile verification handling
function turnstileOnSuccess(token) {
    document.getElementById('submit-button').disabled = false;
    document.getElementById('turnstile-message').textContent = '';
}

function turnstileOnError() {
    document.getElementById('submit-button').disabled = true;
    document.getElementById('turnstile-message').textContent = 'Verification failed. Please try again.';
}

function turnstileOnExpired() {
    document.getElementById('submit-button').disabled = true;
    document.getElementById('turnstile-message').textContent = 'Verification expired. Please verify again.';
}

function turnstileOnTimeout() {
    document.getElementById('submit-button').disabled = true;
    document.getElementById('turnstile-message').textContent = 'Verification timed out. Please try again.';
}

// Autofill from account
document.addEventListener('DOMContentLoaded', function() {
    const autofillCheckbox = document.getElementById('autofill-account');
    if (autofillCheckbox && userAccountData) {
        autofillCheckbox.addEventListener('change', function() {
            if (this.checked && userAccountData) {
                document.querySelector('input[name="first_name"]').value = userAccountData.first_name || '';
                document.querySelector('input[name="last_name"]').value = userAccountData.last_name || '';
                document.querySelector('input[name="email"]').value = userAccountData.email || '';
                document.querySelector('input[name="phone"]').value = userAccountData.phone || '';
                document.querySelector('input[name="date_of_birth"]').value = userAccountData.date_of_birth || '';
            }
        });
    }
});
</script>
