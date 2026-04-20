<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\FlightEnquiry $enquiry
 */
?>
<section class="flight-confirmation py-4">
    <div class="container">
        <?= $this->element('progress_stepper', [
            'currentStep' => 5,
            'roundTrip' => $enquiry->trip_type === 'return'
        ]) ?>

        <div class="text-center mb-5">
            <div class="success-icon mb-3">
                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
            </div>
            <h1 class="mb-3 flight-step-heading">Enquiry Sent Successfully!</h1>
            <p class="lead text-muted">Thank you for your flight enquiry. We have received your request and will get back to you soon.</p>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Enquiry Details</h5>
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
                <h5 class="mb-0">What happens next?</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        <div class="step-circle mb-2">1</div>
                        <h6>Review</h6>
                        <p class="small text-muted">Our team will review your enquiry within 24-48 hours</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="step-circle mb-2">2</div>
                        <h6>Contact</h6>
                        <p class="small text-muted">We'll contact you with availability and pricing details</p>
                    </div>
                    <div class="col-md-4 text-center mb-3">
                        <div class="step-circle mb-2">3</div>
                        <h6>Book</h6>
                        <p class="small text-muted">Complete your booking once flights are confirmed</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                <a href="<?= $this->Url->build(['controller' => 'Pages', 'action' => 'display', 'home']) ?>" class="btn btn-primary btn-lg">Search More Flights</a>
                <a href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'profile']) ?>" class="btn btn-outline-primary btn-lg">View My Profile</a>
            </div>
        </div>
    </div>
</section>

<style>
.success-icon {
    color: #28a745;
}

.step-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #007bff;
    color: white;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}
</style>