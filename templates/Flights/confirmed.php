<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FlightEnquiry $enquiry
 */
?>
<section class="flight-search-results py-4">
    <div class="container">
        <?= $this->element('progress_stepper', [
            'currentStep' => 5,
            'roundTrip' => $enquiry->trip_type === 'return'
        ]) ?>

        <div class="text-center mb-5">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1 class="mb-3 flight-step-heading">Enquiry Sent Successfully!</h1>
            <p class="lead text-muted">Thank you for your flight enquiry. We have received your request and will get back to you soon.</p>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading"">Enquiry Details</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Enquiry ID:</strong> #<?= h($enquiry->id) ?></p>
                        <p><strong>Status:</strong> <span class="badge bg-warning">Pending Review</span></p>
                        <p><strong>Submitted:</strong> <?= h($enquiry->created ? $enquiry->created->format('l jS F Y \a\t H:i') : 'Just now') ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Lead Traveler:</strong> <?= h($enquiry->first_name . ' ' . $enquiry->last_name) ?></p>
                        <p><strong>Email:</strong> <?= h($enquiry->email) ?></p>
                        <p><strong>Passengers:</strong> <?= h($enquiry->number_of_passengers) ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header">
                <h5 class="mb-0 flight-section-heading">What happens next?</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">1</div>
                            <span class="step-label">Review</span>
                        </div>
                        <p class="small text-muted mt-2">Our team will review your enquiry within 24-48 hours</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">2</div>
                            <span class="step-label">Contact</span>
                        </div>
                        <p class="small text-muted mt-2">We'll contact you with availability and pricing details</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="progress-step active">
                            <div class="step-circle mb-2">3</div>
                            <span class="step-label">Book</span>
                        </div>
                        <p class="small text-muted mt-2">Once we have everything we need, we will book your flights</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="confirm-total">
            <div class="confirm-total__left">
                <span class="confirm-total__label">What would you like to do next?</span>
                <span class="confirm-total__sub">Your enquiry reference is #<?= h($enquiry->id) ?></span>
            </div>
            <div class="confirm-total__right">
                <div class="confirm-total__actions">
                    <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>" class="confirm-total__btn">View My Profile</a>
                    <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>" class="confirm-total__btn confirm-total__btn--primary">Search More Flights</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.success-icon {
    font-size: 4rem;
    color: var(--results-green);
}
</style>