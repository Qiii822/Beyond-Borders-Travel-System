<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */

$this->assign('title', 'Change User Password - Users');

?>
<div class="row">
    <div class="column">
        <div class="users form content">

            <?= $this->Form->create($user) ?>

            <fieldset>

                <legend>Change Password for <u><?= h($user->first_name) ?> <?= h($user->last_name) ?></u></legend>

                <div class="row">
                    <div class="column" style="position: relative;">
                        <label class="form-label" for="password">New Password</label>
                        <?= $this->Form->control('password', [
                            'label' => false,
                            'id' => 'password',
                            'value' => '',
                            'class' => 'password-input',
                            'style' => 'padding-right: 3rem;',
                        ]) ?>
                        <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
                    </div>

                    <div class="column" style="position: relative;">
                        <label class="form-label" for="password-confirm">Retype New Password</label>
                        <?= $this->Form->control('password_confirm', [
                            'type' => 'password',
                            'label' => false,
                            'id' => 'password-confirm',
                            'value' => '',
                            'class' => 'password-input',
                            'style' => 'padding-right: 3rem;',
                        ]) ?>
                        <button type="button" class="toggle-password" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#1E88E5;font-size:0.85rem;font-weight:600;">Show</button>
                    </div>
                </div>

            </fieldset>

            <?= $this->Form->button('Submit') ?>
            <?= $this->Form->end() ?>

        </div>
    </div>
</div>
