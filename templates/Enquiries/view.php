<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Enquiry $enquiry
 */
?>
<div class="container py-5">
    <?= $this->Html->link('← Back to Enquiries', ['action' => 'index'], ['class' => 'back-link']) ?>
    <div class="card shadow-sm" style="margin-top: 1rem;">
        <div class="card-body">
        <?= $this->Flash->render() ?>
            <h3 class="mb-4">Enquiry from <strong><?= h(trim(($enquiry->first_name ?? '') . ' ' . ($enquiry->last_name ?? '')) ?: $enquiry->email) ?></strong></h3>
            <div class="row gy-3 mb-4">
                <div class="col-md-4">
                    <div class="text-muted">Email</div>
                    <div><?= $this->Html->link(h($enquiry->email), 'mailto:' . $enquiry->email) ?></div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Submitted</div>
                    <div><?= h($enquiry->created) ?></div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Status</div>
                    <div><?= $enquiry->email_sent ? __('Handled') : __('Pending'); ?></div>
                </div>
            </div>
            <div class="bg-light rounded-3 p-4">
                <h5 class="mb-3">Message</h5>
                <p class="mb-0"><?= $this->Text->autoParagraph(h($enquiry->message)); ?></p>
            </div>
        </div>
    </div>
</div>
