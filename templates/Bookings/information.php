<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Flight|null $selectedOutboundFlight
 * @var \App\Model\Entity\Flight|null $selectedReturnFlight
 * @var bool $roundTrip
 * @var string|null $passengers
 * @var \App\Model\Entity\Hotel|null $hotel
 * @var string|null $checkIn
 * @var string|null $checkOut
 * @var int|null $guests
 * @var string|null $roomType
 * @var array|null $loggedInUser
 * @var \App\Model\Entity\Package|null $package
 * @var array|null $packageSelection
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

$flightSelected  = !empty($selectedOutboundFlight);
$hotelSelected   = !empty($hotel);
$packageSelected = !empty($package);
?>

<section class="booking-information py-4">
    <div class="admin-table-page">

        <?= $this->element('booking_progress_stepper', [
            'currentStep' => 'information',
            'hasFlight'   => $flightSelected,
            'hasHotel'    => $hotelSelected,
            'hasPackage'  => $packageSelected,
            'roundTrip'   => $roundTrip ?? false,
        ]) ?>

        <div style="margin-bottom: 1.5rem;">
            <a href="<?= $this->Url->build(['controller' => 'Bookings', 'action' => 'confirm']) ?>" class="back-link">← Back to Review</a>
            <div style="margin-top: 0.75rem;">
                <h1 style="margin: 0; color: #0B1F3B;">Booking Information</h1>
                <p style="color: #6b7280; margin: 0.25rem 0 0;">Complete the details below to finalise your booking.</p>
            </div>
        </div>

        <?php
        $flightSelection   = $this->request->getSession()->read('FlightSelection');
        $hotelSelection    = $this->request->getSession()->read('HotelSelection');
        $packageSelSession = $this->request->getSession()->read('PackageSelection');

        if ($packageSelSession && !$flightSelection && !$hotelSelection) {
            $submitUrl = ['controller' => 'Bookings', 'action' => 'submitInformation'];
        } elseif ($flightSelection) {
            $submitUrl = ['controller' => 'FlightBookings', 'action' => 'submitFromSession'];
        } else {
            $submitUrl = ['controller' => 'HotelBookings', 'action' => 'submitFromSession'];
        }
        ?>

        <?= $this->Form->create(null, [
            'url'    => $submitUrl,
            'method' => 'post',
            'class'  => 'needs-validation',
            'id'     => 'booking-information-form',
        ]) ?>

        <!-- Hidden fields -->
        <?php if ($flightSelection): ?>
            <?= $this->Form->hidden('_flightSelection', ['value' => json_encode($flightSelection)]) ?>
        <?php endif; ?>
        <?php if ($hotelSelection): ?>
            <?= $this->Form->hidden('_hotelSelection', ['value' => json_encode($hotelSelection)]) ?>
        <?php endif; ?>
        <?php if ($packageSelSession): ?>
            <?= $this->Form->hidden('_packageSelection', ['value' => json_encode($packageSelSession)]) ?>
        <?php endif; ?>

        <!-- ═══════════════ FLIGHT SECTION ═══════════════ -->
        <?php if ($flightSelected): ?>

        <!-- Lead Traveller -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Lead Traveller Information</h5>
            </div>

            <?php if (!empty($loggedInUser)): ?>
            <div style="background: var(--color-surface); border: 1px solid var(--color-border-light); border-radius: 10px; padding: 0.875rem 1rem; margin-bottom: 1.25rem;">
                <div class="form-check">
                    <?= $this->Form->checkbox('autofill_account', [
                        'id'    => 'autofill-account',
                        'class' => 'form-check-input',
                        'value' => '1',
                    ]) ?>
                    <label class="form-check-label" for="autofill-account" style="font-size: 0.9rem; color: var(--color-text);">
                        Autofill from my account
                    </label>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <?= $this->Form->control('first_name', [
                        'label'     => 'First Name',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 50,
                        'pattern'   => '[A-Za-zÀ-ÿ\s]+',
                        'title'     => 'Numbers and special characters are not allowed',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('last_name', [
                        'label'     => 'Last Name',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 50,
                        'pattern'   => '[A-Za-zÀ-ÿ\s]+',
                        'title'     => 'Numbers and special characters are not allowed',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('email', [
                        'label'    => 'Email Address',
                        'class'    => 'form-control',
                        'type'     => 'email',
                        'required' => true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('phone', [
                        'label'       => 'Phone Number',
                        'type'        => 'tel',
                        'class'       => 'form-control',
                        'required'    => true,
                        'maxlength'   => 10,
                        'pattern'     => '^0[2-478][0-9]{8}$',
                        'title'       => 'Please enter a 10 digit Australian phone number without spaces.',
                        'placeholder' => '0212345678',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('date_of_birth', [
                        'type'     => 'date',
                        'label'    => 'Date of Birth',
                        'class'    => 'form-control',
                        'required' => true,
                        'max'      => date('Y-m-d'),
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('gender', [
                        'label'    => 'Gender',
                        'type'     => 'select',
                        'options'  => [
                            ''                  => '-- Select --',
                            'male'              => 'Male',
                            'female'            => 'Female',
                            'prefer not to say' => 'Prefer not to say',
                        ],
                        'class'    => 'form-control',
                        'required' => true,
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Additional Passengers -->
        <?php if (!empty($passengers) && (int)$passengers > 1): ?>
        <div class="admin-table-card" style="margin-bottom: 1rem; padding-bottom: 0.5rem;">
            <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">
                Additional Travellers (<?= (int)$passengers - 1 ?>)
            </h5>
        </div>
        <?php for ($i = 1; $i < (int)$passengers; $i++): ?>
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">
                    Traveller <?= $i + 1 ?> Information
                </h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $this->Form->control("passengers.{$i}.first_name", [
                        'label'     => 'First Name',
                        'type'      => 'text',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 50,
                        'pattern'   => '[A-Za-zÀ-ÿ\s]+',
                        'title'     => 'Numbers and special characters are not allowed',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control("passengers.{$i}.last_name", [
                        'label'     => 'Last Name',
                        'type'      => 'text',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 50,
                        'pattern'   => '[A-Za-zÀ-ÿ\s]+',
                        'title'     => 'Numbers and special characters are not allowed',
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control("passengers.{$i}.date_of_birth", [
                        'label'    => 'Date of Birth',
                        'type'     => 'date',
                        'class'    => 'form-control',
                        'required' => true,
                        'max'      => date('Y-m-d'),
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control("passengers.{$i}.gender", [
                        'label'    => 'Gender',
                        'type'     => 'select',
                        'options'  => [
                            ''                  => '-- Select --',
                            'male'              => 'Male',
                            'female'            => 'Female',
                            'prefer not to say' => 'Prefer not to say',
                        ],
                        'class'    => 'form-control',
                        'required' => true,
                    ]) ?>
                </div>
            </div>
        </div>
        <?php endfor; ?>
        <?php endif; ?>
        <?php endif; ?>

        <!-- ═══════════════ HOTEL SECTION ═══════════════ -->
        <?php if ($hotelSelected): ?>

        <!-- Guest Information (hotel-only bookings) -->
        <?php if (!$flightSelected): ?>
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Guest Information</h5>
            </div>

            <?php if (!empty($loggedInUser)): ?>
            <div style="background: var(--color-surface); border: 1px solid var(--color-border-light); border-radius: 10px; padding: 0.875rem 1rem; margin-bottom: 1.25rem;">
                <div class="form-check">
                    <?= $this->Form->checkbox('autofill_account', [
                        'id'    => 'autofill-account',
                        'class' => 'form-check-input',
                        'value' => '1',
                    ]) ?>
                    <label class="form-check-label" for="autofill-account" style="font-size: 0.9rem; color: var(--color-text);">
                        Autofill from my account
                    </label>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <?= $this->Form->control('first_name', [
                        'label'     => 'First Name',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 50,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('last_name', [
                        'label'     => 'Last Name',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 50,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('email', [
                        'label'    => 'Email Address',
                        'class'    => 'form-control',
                        'type'     => 'email',
                        'required' => true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('phone', [
                        'label'    => 'Phone Number',
                        'type'     => 'tel',
                        'class'    => 'form-control',
                        'required' => true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('date_of_birth', [
                        'type'     => 'date',
                        'label'    => 'Date of Birth',
                        'class'    => 'form-control',
                        'required' => true,
                        'max'      => date('Y-m-d'),
                    ]) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Room Details -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Room Details</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $this->Form->control('room_type', [
                        'type'        => 'text',
                        'label'       => 'Preferred Room Type',
                        'class'       => 'form-control',
                        'placeholder' => 'e.g., Double, Suite, Standard',
                        'value'       => $roomType,
                    ]) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ═══════════════ PACKAGE SECTION ═══════════════ -->
        <?php if ($packageSelected): ?>

        <!-- Guest Information (package-only) -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Guest Information</h5>
            </div>

            <?php if (!empty($loggedInUser)): ?>
            <div style="background: var(--color-surface); border: 1px solid var(--color-border-light); border-radius: 10px; padding: 0.875rem 1rem; margin-bottom: 1.25rem;">
                <div class="form-check">
                    <?= $this->Form->checkbox('autofill_account', [
                        'id'    => 'autofill-account',
                        'class' => 'form-check-input',
                        'value' => '1',
                    ]) ?>
                    <label class="form-check-label" for="autofill-account" style="font-size: 0.9rem; color: var(--color-text);">
                        Autofill from my account
                    </label>
                </div>
            </div>
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <?= $this->Form->control('guest_name', [
                        'label'     => 'Full Name',
                        'class'     => 'form-control',
                        'required'  => true,
                        'maxlength' => 100,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('guest_email', [
                        'label'    => 'Email Address',
                        'class'    => 'form-control',
                        'type'     => 'email',
                        'required' => true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('guest_phone', [
                        'label'       => 'Phone Number',
                        'type'        => 'tel',
                        'class'       => 'form-control',
                        'required'    => true,
                        'maxlength'   => 10,
                        'pattern'     => '^0[2-478][0-9]{8}$',
                        'title'       => 'Please enter a 10-digit Australian phone number without spaces.',
                        'placeholder' => '0212345678',
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Package Details -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">📦 Package Details</h5>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <div style="font-weight: 600; color: var(--color-navy); font-size: 1rem;"><?= h($package->name) ?></div>
                    <?php if ($package->description): ?>
                        <div style="font-size: 0.875rem; color: var(--color-muted); margin-top: 0.25rem;"><?= h($package->description) ?></div>
                    <?php endif; ?>
                    <div style="margin-top: 0.5rem; font-size: 0.875rem; color: var(--color-muted);">
                        <?php if (!empty($package->package_flights)): ?>
                            ✈ <?= count($package->package_flights) ?> flight<?= count($package->package_flights) > 1 ? 's' : '' ?>
                        <?php endif; ?>
                        <?php if (!empty($package->package_hotels)): ?>
                            &nbsp;· 🏨 <?= count($package->package_hotels) ?> hotel<?= count($package->package_hotels) > 1 ? 's' : '' ?>
                        <?php endif; ?>
                        <?php if (!empty($package->package_items)): ?>
                            &nbsp;· 🎁 <?= count($package->package_items) ?> extra<?= count($package->package_items) > 1 ? 's' : '' ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="font-size: 1.25rem; font-weight: 700; color: var(--color-navy);">
                    $<?= $this->Number->format($package->base_price, ['places' => 2]) ?>
                </div>
            </div>
        </div>

        <!-- Package Travel Dates & Passengers -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Travel Dates & Passengers</h5>
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <?= $this->Form->control('check_in_date', [
                        'type'     => 'date',
                        'label'    => 'Check-in Date',
                        'class'    => 'form-control',
                        'required' => true,
                        'min'      => date('Y-m-d'),
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('check_out_date', [
                        'type'     => 'date',
                        'label'    => 'Check-out Date',
                        'class'    => 'form-control',
                        'required' => true,
                        'min'      => date('Y-m-d'),
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('num_passengers', [
                        'type'    => 'number',
                        'label'   => 'Number of Passengers',
                        'class'   => 'form-control',
                        'min'     => 1,
                        'max'     => 20,
                        'value'   => 1,
                        'required' => true,
                    ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $this->Form->control('quoted_price', [
                        'type'     => 'text',
                        'label'    => 'Quoted Price',
                        'class'    => 'form-control',
                        'readonly' => true,
                        'value'    => number_format((float)$package->base_price, 2),
                    ]) ?>
                </div>
            </div>
        </div>

        <?php endif; ?>

        <!-- Special Requests -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Special Requests</h5>
            </div>
            <?= $this->Form->control('special_requests', [
                'label'       => false,
                'type'        => 'textarea',
                'class'       => 'form-control',
                'rows'        => 4,
                'maxlength'   => 500,
                'placeholder' => 'Any special requests, dietary requirements, or additional information...',
            ]) ?>
        </div>

        <!-- Security Verification -->
        <div class="admin-table-card" style="margin-bottom: 1.5rem;">
            <div style="margin-bottom: 1.25rem; padding-bottom: 0.875rem; border-bottom: 1px solid var(--color-border-light);">
                <h5 class="flight-section-heading" style="margin: 0; font-size: 1rem;">Security Verification</h5>
            </div>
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

        <!-- Submit bar -->
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label">Ready to complete your booking?</span>
                <span class="confirm-total__sub">Review your details above before submitting</span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <?= $this->Form->button('Complete Booking', [
                        'type'     => 'submit',
                        'class'    => 'confirm-total__btn confirm-total__btn--primary',
                        'disabled' => true,
                        'id'       => 'submit-button',
                    ]) ?>
                </div>
            </div>
        </div>

        <?= $this->Form->end() ?>
    </div>
</section>

<script>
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

document.addEventListener('DOMContentLoaded', function () {
    const autofillCheckbox = document.getElementById('autofill-account');
    if (autofillCheckbox && userAccountData) {
        autofillCheckbox.addEventListener('change', function () {
            if (this.checked && userAccountData) {
                document.querySelector('input[name="first_name"]').value    = userAccountData.first_name    || '';
                document.querySelector('input[name="last_name"]').value     = userAccountData.last_name     || '';
                document.querySelector('input[name="email"]').value         = userAccountData.email         || '';
                document.querySelector('input[name="phone"]').value         = userAccountData.phone         || '';
                document.querySelector('input[name="date_of_birth"]').value = userAccountData.date_of_birth || '';
            }
        });
    }
});
</script>