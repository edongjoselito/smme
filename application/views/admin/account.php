<?php defined('BASEPATH') OR exit('No direct script access allowed');
$fields = array(
	'current_password' => array('Current password', 'current-password', $admin->must_change_password ? 'The one-time password you just signed in with.' : ''),
	'new_password'     => array('New password', 'new-password', "At least {$min_length} characters. A few unrelated words work well."),
	'confirm_password' => array('Repeat the new password', 'new-password', ''),
);
?>
    <div class="narrow">
      <h1><?= $admin->must_change_password ? 'Choose your own password' : 'Account' ?></h1>
<?php if ($admin->must_change_password): ?>
      <p class="lead">You signed in with a one-time password. Set your own to open the FAQ manager.</p>
<?php else: ?>
      <p class="lead">
        Signed in as <strong><?= html_escape($admin->username) ?></strong>.
<?php if ( ! empty($previous_login[0])): ?>
        Your previous sign-in was <?= date('F j, Y, g:i A', strtotime($previous_login[0])) ?> from <?= html_escape($previous_login[1]) ?>. If that was not you, change your password now.
<?php endif; ?>
      </p>
      <h2>Change password</h2>
<?php endif; ?>
      <?= form_open('admin/account', array('class' => 'form')) ?>
<?php foreach ($fields as $name => list($label, $autocomplete, $hint)): $error = isset($errors[$name]) ? $errors[$name] : ''; ?>
        <div class="field<?= $error ? ' field--error' : '' ?>">
          <label for="<?= $name ?>"><?= $label ?></label>
          <input id="<?= $name ?>" name="<?= $name ?>" type="password" maxlength="72" autocomplete="<?= $autocomplete ?>" required<?= ($hint || $error) ? ' aria-describedby="'.$name.'-help"' : '' ?><?= $error ? ' aria-invalid="true"' : '' ?> />
<?php if ($hint || $error): ?>
          <p class="help" id="<?= $name ?>-help"><?= html_escape($error ?: $hint) ?></p>
<?php endif; ?>
        </div>
<?php endforeach; ?>
        <div class="actions">
          <button class="btn btn--primary" type="submit"><?= $admin->must_change_password ? 'Save password' : 'Change password' ?></button>
        </div>
      <?= form_close() ?>
    </div>
