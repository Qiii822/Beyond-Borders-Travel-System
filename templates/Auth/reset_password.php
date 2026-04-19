<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

$this->layout = 'login';
$this->assign('title', 'Reset Password');
?>
<div class="container login">
    <div class="row">
        <div class="column column-50 column-offset-25">

            <div class="users form content">

                <?= $this->Form->create($user) ?>

                <fieldset>

                    <legend>Reset Your Password</legend>

                    <?= $this->Flash->render() ?>

                    <div style="position: relative;">
                        <label class="form-label" for="password">New Password</label>
                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'label' => false,
                            'id' => 'password',
                            'required' => true,
                            'autofocus' => true,
                            'value' => '',
                            'class' => 'password-input',
                            'style' => 'padding-right: 3rem;',
                        ]) ?>
                        <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
                    </div>

                    <div style="position: relative; margin-top: 1rem;">
                        <label class="form-label" for="password-confirm">Repeat New Password</label>
                        <?= $this->Form->control('password_confirm', [
                            'type' => 'password',
                            'label' => false,
                            'id' => 'password-confirm',
                            'required' => true,
                            'value' => '',
                            'class' => 'password-input',
                            'style' => 'padding-right: 3rem;',
                        ]) ?>
                        <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
                    </div>

                </fieldset>

                <?= $this->Form->button('Reset Password') ?>
                <?= $this->Form->end() ?>

                <hr class="hr-between-buttons">

                <?= $this->Html->link('Back to login', ['controller' => 'Auth', 'action' => 'login'], ['class' => 'button button-outline']) ?>

            </div>
        </div>
    </div>
</div>
