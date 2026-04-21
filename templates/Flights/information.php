<?php
/**
 * @var \App\View\AppView $this
 * @var string $from
 * @var string $to
 * @var string $from_label
 * @var string $to_label
 * @var string $departure_date
 * @var string $return_date
 * @var string $seat_type
 * @var string $passengers
 * @var string $airline_id
 * @var string $max_price
 * @var \App\Model\Entity\Flight $selectedOutboundFlight
 * @var \App\Model\Entity\Flight|null $selectedReturnFlight
 * @var bool $roundTrip
 * @var string $trip_type
 * @var string $selectedOutboundId
 * @var string $selectedReturnId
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
<section class="flight-information py-4">
    <div class="container">
        <?php
        $formatFlightDate = function (?string $date): string {
            if (empty($date)) {
                return 'Any date';
            }
            try {
                $dt = new DateTimeImmutable($date);
                return $dt->format('l jS F Y');
            } catch (Throwable $e) {
                return $date;
            }
        };
        $formatFlightTime = function ($datetime): string {
            if (!$datetime) {
                return '';
            }
            try {
                return $datetime->format('l jS F Y H:i');
            } catch (Throwable $e) {
                return (string)$datetime;
            }
        };
        ?>

        <?= $this->element('progress_stepper', [
            'currentStep' => 4,
            'roundTrip' => $roundTrip ?? false
        ]) ?>

        <h1 class="mb-4 flight-step-heading">Traveler Information</h1>

        <?= $this->Form->create(null, [
            'url' => ['controller' => 'Flights', 'action' => 'confirmed'],
            'method' => 'post',
            'class' => 'needs-validation',
            'novalidate' => true
        ]) ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Lead Traveler Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $this->Form->control('first_name', [
                            'label' => 'First Name',
                            'type' => 'text',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('last_name', [
                            'label' => 'Last Name',
                            'type' => 'text',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('email', [
                            'label' => 'Email Address',
                            'type' => 'email',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control('phone', [
                            'label' => 'Phone Number',
                            'type' => 'tel',
                            'class' => 'form-control'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>

        <?php for ($i = 1; $i < (int)$passengers; $i++): ?>
        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">Additional Traveler <?= $i + 1 ?> Information</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $this->Form->control("guests.{$i}.first_name", [
                            'label' => 'First Name',
                            'type' => 'text',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("guests.{$i}.last_name", [
                            'label' => 'Last Name',
                            'type' => 'text',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("guests.{$i}.date_of_birth", [
                            'label' => 'Date of Birth',
                            'type' => 'date',
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("guests.{$i}.gender", [
                            'label' => 'Gender',
                            'type' => 'select',
                            'options' => [
                                'male' => 'Male',
                                'female' => 'Female',
                                'prefer not to say' => 'Prefer not to say'
                            ],
                            'class' => 'form-control',
                            'required' => true
                        ]) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $this->Form->control("guests.{$i}.seat_preference", [
                            'label' => 'Seat Preference',
                            'type' => 'select',
                            'options' => [
                                '' => 'No preference',
                                'window' => 'Window',
                                'aisle' => 'Aisle',
                                'middle' => 'Middle'
                            ],
                            'class' => 'form-control'
                        ]) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endfor; ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <?= $this->Form->control('special_requests', [
                        'label' => 'Special Requests or Comments',
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 4,
                        'placeholder' => 'Any special requests, dietary requirements, or additional information...'
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Security Verification</label>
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
            </div>
        </div>

        <div class="d-grid gap-3">
            <?= $this->Form->button('Send Enquiry', [
                'type' => 'submit',
                'class' => 'btn btn-primary btn-lg',
                'disabled' => true,
                'id' => 'submit-button'
            ]) ?>
            <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'confirm', '?' => ['selected_outbound' => $selectedOutboundFlight->id, 'selected_return' => $selectedReturnFlight ? $selectedReturnFlight->id : null]]) ?>" class="btn btn-outline-secondary">Back to Review</a>
        </div>

        <?= $this->Form->end() ?>
    </div>
</section>

<script>
    var turnstileMessageBlock = document.querySelector('#turnstile-message');
    var submitButton = document.querySelector('#submit-button');

    function turnstileOnSuccess(token) {
        turnstileMessageBlock.style.display = 'none';
        submitButton.removeAttribute('disabled');
    }

    function turnstileOnError() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge error. Please refresh and try again.";
        submitButton.setAttribute('disabled', true);
    }

    function turnstileOnExpired() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge expired. Please validate again.";
        submitButton.setAttribute('disabled', true);
    }

    function turnstileOnTimeout() {
        turnstileMessageBlock.style.display = 'block';
        turnstileMessageBlock.innerText = "Challenge timed out. Please try again.";
        submitButton.setAttribute('disabled', true);
    }
</script>