<?php
/**
 * @var \App\View\AppView $this
 */

$this->layout = 'login';
$this->assign('title', 'Forget Password');
?>

<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="card-title mb-4">Forgot Password</h2>

        <?= $this->Flash->render() ?>

        <p style="color: #6b7280; margin-bottom: 1.5rem;">
            Enter your email address registered with our system below to reset your password.
        </p>

        <?= $this->Form->create() ?>

        <div class="mb-4">
            <?= $this->Form->control('email', [
                'type' => 'email',
                'required' => true,
                'autofocus' => true,
                'label' => false,
                'class' => 'form-control',
                'placeholder' => 'Email address',
                'type' => 'email'
            ]) ?>
        </div>

        <div class="d-grid mb-3">
            <?= $this->Form->button('Send verification email', ['class' => 'button']) ?>
        </div>

        <?= $this->Form->end() ?>

        <hr>

        <?= $this->Html->link('Back to login', ['controller' => 'Auth', 'action' => 'login'], ['class' => 'button button-outline']) ?>
    </div>
</div>
