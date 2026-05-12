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

$flightSelected = !empty($selectedOutboundFlight);
$hotelSelected = !empty($hotel);
?>

<section class="booking-information py-4">
    <div class="container">

        <div class="page-step-header mb-4">
            <h1 class="flight-step-heading mb-1">Booking Information</h1>
            <p class="text-muted mb-0">Complete the details below to finalize your booking</p>
        </div>

        <?php 
        // Determine which controller to POST to based on what's selected
        $flightSelection = $this->request->getSession()->read('FlightSelection');
        $hotelSelection = $this->request->getSession()->read('HotelSelection');
        
        $submitUrl = $flightSelection 
            ? ['controller' => 'FlightBookings', 'action' => 'submitFromSession']
            : ['controller' => 'HotelBookings', 'action' => 'submitFromSession'];
        ?>

        <?= $this->Form->create(null, [
            'url' => $submitUrl,
            'method' => 'post',
            'class' => 'needs-validation',
            'id' => 'booking-information-form',
        ]) ?>

        <!-- Hidden fields to preserve selection data -->
        <?php if ($flightSelection): ?>
            <?= $this->Form->hidden('_flightSelection', ['value' => json_encode($flightSelection)]) ?>
        <?php endif; ?>
        <?php if ($hotelSelection): ?>
            <?= $this->Form->hidden('_hotelSelection', ['value' => json_encode($hotelSelection)]) ?>
        <?php endif; ?>

        <!-- FLIGHT SECTION -->
        <?php if ($flightSelected): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Flight Booking Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="text-muted small">Outbound Flight</div>
                        <div>
                            <?= h($selectedOutboundFlight->airline->airline_name) ?> <?= h($selectedOutboundFlight->flight_number) ?>
                            (<?= $this->Time->format($selectedOutboundFlight->departure_time, 'MMM dd') ?>)
                        </div>
                    </div>
                    <?php if (!empty($selectedReturnFlight)): ?>
                    <div class="col-md-6">
                        <div class="text-muted small">Return Flight</div>
                        <div>
                            <?= h($selectedReturnFlight->airline->airline_name) ?> <?= h($selectedReturnFlight->flight_number) ?>
                            (<?= $this->Time->format($selectedReturnFlight->departure_time, 'MMM dd') ?>)
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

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

        <!-- Additional Passengers -->
        <?php if (!empty($passengers) && (int)$passengers > 1): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Additional Travellers (<?= (int)$passengers - 1 ?>)</h5>
            </div>
        </div>
        <?php for ($i = 1; $i < (int)$passengers; $i++): ?>
        <div class="card mb-4 shadow-sm passenger-card">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">
                    Traveller <?= $i + 1 ?> Information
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
        <?php endif; ?>
        <?php endif; ?>

        <!-- HOTEL SECTION -->
        <?php if ($hotelSelected): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Hotel Booking Details</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Hotel</div>
                        <div><?= h($hotel->name) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Location</div>
                        <div><?= h($hotel->city) ?> <?= $hotel->country ? h($hotel->country->country_name) : '' ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Check-in</div>
                        <div><?= h($checkIn) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Check-out</div>
                        <div><?= h($checkOut) ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Guests</div>
                        <div><?= h($guests) ?> guest<?= $guests != 1 ? 's' : '' ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guest / Primary Contact -->
        <?php if (!$flightSelected): ?>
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
        <?php endif; ?>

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
                            'value' => $roomType,
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Special Requests (Common to both) -->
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

        <!-- Submit bar -->
        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label">Ready to complete your booking?</span>
                <span class="confirm-total__sub">Review your details above before submitting</span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?php 
                        if ($flightSelected) {
                            echo $this->Url->build([
                                'controller' => 'Flights',
                                'action' => 'confirm',
                                '?' => [
                                    'selected_outbound' => $selectedOutboundFlight->id,
                                    'selected_return' => $selectedReturnFlight?->id,
                                ],
                            ]);
                        } else {
                            echo $this->Url->build([
                                'controller' => 'Hotels',
                                'action' => 'confirm',
                                $hotel->id,
                                '?' => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests]
                            ]);
                        }
                    ?>" class="confirm-total__btn">
                        &larr; Back to Review
                    </a>
                    <?= $this->Form->button('Complete Booking', [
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
