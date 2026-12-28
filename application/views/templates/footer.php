<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <a class="brand brand--footer" href="<?= $active === 'home' ? '#top' : site_url() ?>">
          <img src="<?= base_url('assets/smme-logo.svg') ?>" alt="" />
          <span class="brand__text"><strong>SDO Davao Oriental</strong><small>School Management Monitoring and Evaluation</small></span>
        </a>
        <p>Measure. Learn. Improve.</p>
      </div>
      <div>
        <h3>Portal</h3>
        <a href="<?= site_url('about') ?>">About SMME</a>
        <a href="<?= site_url('smea') ?>">SMEA</a>
        <a href="<?= site_url('sbm') ?>">SBM</a>
        <a href="<?= site_url('siif') ?>">SIIF</a>
        <a href="<?= site_url('sgc') ?>">SGC</a>
        <a href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Reporting</a>
        <a href="<?= site_url('resources') ?>">Resources</a>
      </div>
      <div>
        <h3>Official References</h3>
<?php foreach ($footer_refs as [$url, $label]): ?>
        <a href="<?= html_escape($url) ?>" target="_blank" rel="noopener noreferrer"><?= html_escape($label) ?></a>
<?php endforeach; ?>
        <a href="https://depeddavor.com/memo/" target="_blank" rel="noopener noreferrer">Division Memoranda</a>
        <a href="https://depeddavor.com/" target="_blank" rel="noopener noreferrer">SDO Davao Oriental</a>
      </div>
      <div>
        <h3>Division Office</h3>
        <p>Government Center, Dahican<br />City of Mati, Davao Oriental</p>
        <a href="<?= site_url('faq') ?>">FAQ &amp; Inquiries</a>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>© <span id="current-year"></span> Schools Division of Davao Oriental SMME Portal.</p>
      <p>Website concept. Replace placeholder forms, schedules, contact details, and resource links with approved official destinations before publication.</p>
    </div>
  </footer>

  <button class="back-to-top" type="button" aria-label="Back to top">
    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m18 15-6-6-6 6"/></svg>
  </button>

  <div class="toast" role="status" aria-live="polite" aria-atomic="true">
    <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>
    <span></span>
  </div>

  <script src="<?= base_url('assets/script.js') ?>?v=5"></script>
</body>
</html>
