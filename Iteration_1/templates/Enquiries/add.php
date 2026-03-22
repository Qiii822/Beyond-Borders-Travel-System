<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */
?>
<div class="row">
    <div class="column">
        <div class="enquiries form content">
            <?= $this->Form->create($enquiry) ?>
            <fieldset>
                <legend><?= __('Contact Us') ?></legend>
                <br>
                <?php
                    echo $this->Form->control('full_name', ['label' => 'Full Name']);
                    echo $this->Form->control('email', ['label' => 'Email Address']);
                    echo $this->Form->control('body', ['label' => 'Message']);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
