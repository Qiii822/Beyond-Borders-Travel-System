<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="account-page">
    <div class="account-card">

        <div class="account-header">
            <h1>My Account</h1>

            <?= $this->Html->link(
                'Edit Profile',
                ['controller' => 'Users', 'action' => 'editProfile'],
                ['class' => 'button edit-btn']
            ) ?>
        </div>

        <p class="account-subtitle">Here is your profile information.</p>

        <div class="account-info">
            <div><strong>First Name:</strong> <?= h($user->first_name) ?></div>
            <div><strong>Last Name:</strong> <?= h($user->last_name) ?></div>
            <div><strong>Email:</strong> <?= h($user->email) ?></div>
            <div><strong>Date of Birth:</strong> <?= h($user->date_of_birth->format('d/m/Y')) ?></div>
            <div><strong>Gender:</strong> <?= h($user->gender) ?></div>
            <div><strong>Phone Number:</strong> <?= h($user->phone_number) ?></div>
        </div>

    </div>

    <div class="account-card">
        <div class="account-header">    
            <h1>My Flight Enquiries</h1>
        </div>
        <p>View flight enquiries, passenger details, and manage booking enquiries.</p>
        <a href="<?= $this->Url->build(['controller' => 'FlightEnquiries', 'action' => 'myEnquiries']) ?>" class="primary-btn">
            View my Enquiries
        </a>
    </div>
</div>
