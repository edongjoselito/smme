<?php defined('BASEPATH') OR exit('No direct script access allowed');
$fields = array(
	'current_password' => array('Current password', 'current-password', $admin->must_change_password ? 'The password you just signed in with.' : ''),
	'new_password'     => array('New password', 'new-password', "At least {$min_length} characters. A few unrelated words work well."),
	'confirm_password' => array('Repeat the new password', 'new-password', ''),
);
?>
    <div class="head"><h1><?= $admin->must_change_password ? 'Choose your own password' : 'Account' ?></h1></div>
<?php if ( ! $admin->must_change_password): ?>
    <section class="block">
      <div class="block__text">
        <h2>Your profile</h2>
        <p>
          You are signed in as <strong><?= html_escape($admin->username) ?></strong>.
<?php if ( ! empty($previous_login[0])): ?>
          Your previous sign-in was <?= date('F j, Y, g:i A', strtotime($previous_login[0])) ?> from <?= html_escape($previous_login[1]) ?>. If that was not you, change your password now.
<?php endif; ?>
        </p>
      </div>
      <?= form_open_multipart('admin/account/profile', array('class' => 'form form--profile', 'data-guard' => '')) ?>
        <div class="photo">
          <span class="photo__preview"><?= avatar($admin) ?></span>
          <div>
            <input class="sr-only" id="photo" name="photo" type="file" accept="image/*" aria-describedby="photo-help" />
            <label class="btn" for="photo"><?= icon('camera') ?><?= $admin->photo_at === NULL ? 'Add a photo' : 'Change photo' ?></label>
            <p class="help" id="photo-help">The middle of the photo is used, as a circle.</p>
          </div>
        </div>
        <div class="field">
          <label for="full_name">Name</label>
          <input id="full_name" name="full_name" type="text" maxlength="80" value="<?= html_escape((string) $admin->full_name) ?>" placeholder="<?= html_escape($admin->username) ?>" autocomplete="name" aria-describedby="full_name-help" />
          <p class="help" id="full_name-help">Shown in the top bar with your photo. You still sign in with your username.</p>
        </div>
        <div class="actions">
          <button class="btn btn--primary" type="submit">Save profile</button>
<?php if ($admin->photo_at !== NULL): ?>
          <button class="link link--danger" type="submit" name="remove_photo" value="1"><?= icon('trash-2') ?>Remove photo</button>
<?php endif; ?>
        </div>
      <?= form_close() ?>
    </section>
<?php endif; ?>
    <section class="block">
      <div class="block__text">
<?php if ($admin->must_change_password): ?>
        <p>The password you signed in with was one-time or too short. Set your own to open the FAQ manager.</p>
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
