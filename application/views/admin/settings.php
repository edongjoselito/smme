<?php defined('BASEPATH') OR exit('No direct script access allowed');
$site_error   = isset($errors['site_key']) ? $errors['site_key'] : '';
$secret_error = isset($errors['secret_key']) ? $errors['secret_key'] : '';
$host = parse_url(base_url(), PHP_URL_HOST);
?>
    <div class="head"><h1>Settings</h1></div>

    <section class="block">
      <div class="block__text">
        <h2>“I’m not a robot” check <span class="tag<?= $recaptcha->is_on() ? ' tag--on' : '' ?>"><?= $recaptcha->is_on() ? 'On' : 'Off' ?></span></h2>
<?php if ($recaptcha->is_on()): ?>
        <p>Every sign-in asks for the Google reCAPTCHA check<?= $recaptcha->is_local() ? ', except here: it is skipped on localhost while you develop' : '' ?>.</p>
      </div>
      <?= form_open('admin/settings/recaptcha-off', array('class' => 'form')) ?>
        <div class="actions"><button class="btn" type="submit">Turn off</button></div>
      <?= form_close() ?>
<?php elseif ($recaptcha->has_keys()): ?>
        <p>The keys are saved. Tick the box to test them, then turn the check on for every sign-in.</p>
      </div>
      <?= form_open('admin/settings/recaptcha-on', array('class' => 'form')) ?>
<?php $this->load->view('admin/recaptcha_box', array('recaptcha' => $recaptcha)); ?>
        <div class="actions"><button class="btn btn--primary" type="submit">Test and turn on</button></div>
      <?= form_close() ?>
<?php else: ?>
        <p>Adds a Google reCAPTCHA check to every sign-in. Enter your keys to begin.</p>
      </div>
<?php endif; ?>
    </section>

    <section class="block">
      <div class="block__text">
        <h2>Google reCAPTCHA keys</h2>
        <p>In Google’s reCAPTCHA console, choose the v2 “I’m not a robot” checkbox and add <strong><?= html_escape($host) ?></strong> to the domains.</p>
      </div>
      <?= form_open('admin/settings', array('class' => 'form form--two', 'data-guard' => '')) ?>
        <div class="field<?= $site_error ? ' field--error' : '' ?>">
          <label for="site_key">Site key</label>
          <input id="site_key" name="site_key" type="text" maxlength="100" value="<?= html_escape($site_key) ?>" autocomplete="off" spellcheck="false" required<?= $site_error ? ' aria-invalid="true" aria-describedby="site_key-help"' : '' ?> />
<?php if ($site_error): ?>
          <p class="help" id="site_key-help"><?= html_escape($site_error) ?></p>
<?php endif; ?>
        </div>
        <div class="field<?= $secret_error ? ' field--error' : '' ?>">
          <label for="secret_key">Secret key</label>
          <input id="secret_key" name="secret_key" type="text" maxlength="100" autocomplete="off" spellcheck="false" aria-describedby="secret_key-help"<?= $recaptcha->has_keys() ? '' : ' required' ?><?= $secret_error ? ' aria-invalid="true"' : '' ?> />
          <p class="help" id="secret_key-help"><?php if ($secret_error): ?><?= html_escape($secret_error) ?><?php elseif ($recaptcha->has_keys()): ?>Saved, ending in <?= html_escape($recaptcha->secret_hint()) ?>. Leave this empty to keep it.<?php else: ?>It is never shown again after saving.<?php endif; ?></p>
        </div>
        <div class="actions"><button class="btn<?= $recaptcha->has_keys() && ! $recaptcha->is_on() ? '' : ' btn--primary' ?>" type="submit">Save keys</button></div>
<?php if ($recaptcha->is_on()): ?>
        <p class="help">New keys turn the check off until you test them here.</p>
<?php endif; ?>
      <?= form_close() ?>
    </section>
