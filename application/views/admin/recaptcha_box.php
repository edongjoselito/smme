<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
        <div class="recaptcha">
          <div class="g-recaptcha" data-sitekey="<?= html_escape($recaptcha->site_key()) ?>"></div>
          <noscript>Turn on JavaScript to complete the “I’m not a robot” check.</noscript>
        </div>
        <script src="https://www.google.com/recaptcha/api.js" async defer></script>
