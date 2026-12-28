<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
    <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="" width="52" height="52" />
    <h1>SMME Admin</h1>
    <p class="gate__lead">Sign in to manage the portal’s FAQs.</p>
<?php if (isset($errors['form'])): ?>
    <p class="message message--error" role="alert"><?= html_escape($errors['form']) ?></p>
<?php endif; ?>
    <?= form_open('admin/login', array('class' => 'form')) ?>
      <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="<?= html_escape($username) ?>" maxlength="60" autocomplete="username" autocapitalize="none" spellcheck="false" required<?= $username === '' ? ' autofocus' : '' ?> />
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" maxlength="72" autocomplete="current-password" required<?= $username === '' ? '' : ' autofocus' ?> />
      </div>
      <div class="offscreen" aria-hidden="true">
        <label for="website">Leave this empty</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" />
      </div>
      <button class="btn btn--primary btn--wide" type="submit">Sign in</button>
    <?= form_close() ?>
    <a class="gate__back" href="<?= site_url() ?>">Back to the portal</a>
