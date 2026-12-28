<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
    <img class="gate__logo" src="<?= base_url('assets/smme-logo.svg') ?>" alt="" width="96" height="96" />
    <h1>SMME Admin</h1>
    <p class="lead">Sign in to manage the portal’s FAQs.</p>
<?php if (isset($errors['form'])): ?>
    <p class="message message--error" role="alert" data-notice="error"><?= icon('circle-alert') ?><span><?= html_escape($errors['form']) ?></span></p>
<?php endif; ?>
    <?= form_open('admin/login', array('class' => 'form')) ?>
      <div class="float">
        <input id="username" name="username" type="text" value="<?= html_escape($username) ?>" maxlength="60" placeholder=" " autocomplete="username" autocapitalize="none" spellcheck="false" required<?= $username === '' ? ' autofocus' : '' ?> />
        <label for="username">Username</label>
      </div>
      <div class="float reveal">
        <input id="password" name="password" type="password" maxlength="72" placeholder=" " autocomplete="current-password" required<?= $username === '' ? '' : ' autofocus' ?> />
        <label for="password">Password</label>
        <?php $this->load->view('admin/eye_button', array('for' => 'password')); ?>
      </div>
      <div class="offscreen" aria-hidden="true">
        <label for="website">Leave this empty</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" />
      </div>
<?php if ($recaptcha->is_required()) $this->load->view('admin/recaptcha_box', array('recaptcha' => $recaptcha)); ?>
      <button class="btn btn--primary btn--wide" type="submit">Sign in</button>
    <?= form_close() ?>
    <a class="gate__back" href="<?= site_url() ?>">Back to the portal</a>
