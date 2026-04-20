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

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Trip summary</h5>
                <p class="mb-1"><strong>Route:</strong> <?= h($from_label ?? $from) ?> → <?= h($to_label ?? $to) ?></p>
                <p class="mb-1"><strong>Depart:</strong> <?= h($formatFlightDate($departure_date)) ?></p>
                <p class="mb-1"><strong>Return:</strong> <?= h($roundTrip ? $formatFlightDate($return_date) : 'One-way') ?></p>
                <p class="mb-1"><strong>Passengers:</strong> <?= h($passengers ?: 1) ?></p>
                <p class="mb-0"><strong>Cabin:</strong> <?= h($seat_type ? ucwords(strtolower(str_replace('_', ' ', $seat_type))) : 'Any class') ?></p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card flight-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Outbound flight</h5>
                        <p><strong><?= h($selectedOutboundFlight->airline->name ?? 'Unknown Airline') ?></strong></p>
                        <p><?= h($selectedOutboundFlight->departure_airport->code ?? '') ?> → <?= h($selectedOutboundFlight->arrival_airport->code ?? '') ?></p>
                        <p><?= h($formatFlightTime($selectedOutboundFlight->departure_time)) ?> → <?= h($formatFlightTime($selectedOutboundFlight->arrival_time)) ?></p>
                        <p><strong>Price:</strong> $<?= h(number_format($selectedOutboundFlight->price, 0)) ?> per passenger</p>
                    </div>
                </div>
            </div>
            <?php if ($roundTrip && $selectedReturnFlight): ?>
                <div class="col-lg-6">
                    <div class="card flight-card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Return flight</h5>
                            <p><strong><?= h($selectedReturnFlight->airline->name ?? 'Unknown Airline') ?></strong></p>
                            <p><?= h($selectedReturnFlight->departure_airport->code ?? '') ?> → <?= h($selectedReturnFlight->arrival_airport->code ?? '') ?></p>
                            <p><?= h($formatFlightTime($selectedReturnFlight->departure_time)) ?> → <?= h($formatFlightTime($selectedReturnFlight->arrival_time)) ?></p>
                            <p><strong>Price:</strong> $<?= h(number_format($selectedReturnFlight->price, 0)) ?> per passenger</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-3">Total estimated cost</h5>
                <?php $totalPrice = ((int)$selectedOutboundFlight->price + ($roundTrip && $selectedReturnFlight ? (int)$selectedReturnFlight->price : 0)) * ((int)$passengers ?: 1); ?>
                <p class="fs-4">$<?= h(number_format($totalPrice, 0)) ?></p>
            </div>
        </div>

        <?= $this->Form->create(null, [
            'url' => ['controller' => 'Flights', 'action' => 'confirmed'],
            'method' => 'post',
            'class' => 'needs-validation',
            'novalidate' => true
        ]) ?>

        <!-- Hidden fields to pass flight selection data -->
        <?= $this->Form->hidden('from', ['value' => $from]) ?>
        <?= $this->Form->hidden('to', ['value' => $to]) ?>
        <?= $this->Form->hidden('departure_date', ['value' => $departure_date]) ?>
        <?= $this->Form->hidden('return_date', ['value' => $return_date]) ?>
        <?= $this->Form->hidden('seat_type', ['value' => $seat_type]) ?>
        <?= $this->Form->hidden('passengers', ['value' => $passengers]) ?>
        <?= $this->Form->hidden('airline_id', ['value' => $airline_id]) ?>
        <?= $this->Form->hidden('max_price', ['value' => $max_price]) ?>
        <?= $this->Form->hidden('selected_outbound', ['value' => $selectedOutboundFlight->id]) ?>
        <?= $this->Form->hidden('selected_return', ['value' => $selectedReturnFlight ? $selectedReturnFlight->id : '']) ?>
        <?= $this->Form->hidden('trip_type', ['value' => $trip_type]) ?>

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
            <?php $backQuery = ['from' => $from, 'to' => $to, 'depart' => $departure_date, 'return-date' => $return_date, 'airline_id' => $airline_id, 'seat_type' => $seat_type, 'passengers' => $passengers, 'max_price' => $max_price, 'selected_outbound' => $selectedOutboundFlight->id, 'trip_type' => $trip_type];
            if (!empty($selectedReturnFlight)) {
                $backQuery['selected_return'] = $selectedReturnFlight->id;
            }
            ?>
            <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'confirm', '?' => $backQuery]) ?>" class="btn btn-outline-secondary">Back to Review</a>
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