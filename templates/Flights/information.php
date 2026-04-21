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
?>
<section class="flight-search-results py-4">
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

        <h1 class="mb-4 flight-step-heading">Traveller Information</h1>

        <?= $this->Form->create(null, [
            'url' => ['controller' => 'Flights', 'action' => 'confirmed'],
            'method' => 'post',
            'class' => 'needs-validation',
            'novalidate' => true
        ]) ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">Lead Traveller Information</h5>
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
                <h5 class="mb-0 flight-section-heading">Additional Traveller <?= $i + 1 ?> Information</h5>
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
                </div>
            </div>
        </div>
        <?php endfor; ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <div class="mb-3">
                    <?= $this->Form->control('special_requests', [
                        'label' => ['text' => 'Special Requests or Comments', 'class' => 'form-label flight-section-heading'],
                        'type' => 'textarea',
                        'class' => 'form-control',
                        'rows' => 4,
                        'placeholder' => 'Any special requests, dietary requirements, or additional information...'
                    ]) ?>
                </div>
            </div>
        </div>

        <div class="confirm-total mt-4">
            <div class="confirm-total__left">
                <span class="confirm-total__label">Ready to send your enquiry?</span>
                <span class="confirm-total__sub">Review your details above before submitting</span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build(['controller' => 'Flights', 'action' => 'confirm', '?' => ['selected_outbound' => $selectedOutboundFlight->id, 'selected_return' => $selectedReturnFlight ? $selectedReturnFlight->id : null]]) ?>" class="confirm-total__btn">
                        &larr; Back to Review
                    </a>
                    <?= $this->Form->button('Send Enquiry', [
                        'type' => 'submit',
                        'class' => 'confirm-total__btn confirm-total__btn--primary'
                    ]) ?>
                </div>
            </div>
        </div>

        <?= $this->Form->end() ?>
    </div>
</section>