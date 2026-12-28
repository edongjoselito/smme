<?php defined('BASEPATH') OR exit('No direct script access allowed');
$fields = array(
	'current_password' => array('Current password', 'current-password', $admin->must_change_password ? 'The one-time password you just signed in with.' : ''),
	'new_password'     => array('New password', 'new-password', "At least {$min_length} characters. A few unrelated words work well."),
	'confirm_password' => array('Repeat the new password', 'new-password', ''),
);
?>
    <div class="head"><h1><?= $admin->must_change_password ? 'Choose your own password' : 'Account' ?></h1></div>
<?php if ( ! $admin->must_change_password): ?>
    <section class="block block--wide">
      <div class="block__text">
        <h2>Signed in as <?= html_escape($admin->username) ?></h2>
        <p>
          <?= $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' ?>.
<?php if ( ! empty($previous_login[0])): ?>
          Your previous sign-in was <?= date('F j, Y, g:i A', strtotime($previous_login[0])) ?> from <?= html_escape($previous_login[1]) ?>. If that was not you, change your password now.
<?php endif; ?>
        </p>
      </div>
    </section>
<?php endif; ?>
    <section class="block">
      <div class="block__text">
<?php if ($admin->must_change_password): ?>
        <p>You signed in with a one-time password. Set your own to open the FAQ manager.</p>
<?php else: ?>
        <h2>Change password</h2>
        <p>Any other signed-in browser is signed out when you change it.</p>
<?php endif; ?>
      </div>
      <?= form_open('admin/account', array('class' => 'form form--three')) ?>
<?php foreach ($fields as $name => list($label, $autocomplete, $hint)): $error = isset($errors[$name]) ? $errors[$name] : ''; ?>
        <div class="field<?= $error ? ' field--error' : '' ?>">
          <label for="<?= $name ?>"><?= $label ?></label>
          <div class="reveal">
            <input id="<?= $name ?>" name="<?= $name ?>" type="password" maxlength="72" autocomplete="<?= $autocomplete ?>" required<?= ($hint || $error) ? ' aria-describedby="'.$name.'-help"' : '' ?><?= $error ? ' aria-invalid="true"' : '' ?> />
            <?php $this->load->view('admin/eye_button', array('for' => $name)); ?>
          </div>
<?php if ($hint || $error): ?>
          <p class="help" id="<?= $name ?>-help"><?= html_escape($error ?: $hint) ?></p>
<?php endif; ?>
        </div>
<?php endforeach; ?>
        <div class="actions">
          <button class="btn btn--primary" type="submit"><?= $admin->must_change_password ? 'Save password' : 'Change password' ?></button>
        </div>
      <?= form_close() ?>
    </section>
