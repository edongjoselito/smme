<?php
$activePage = $activePage ?? 'home';
?>
  <a class="skip-link" href="#main-content">Skip to main content</a>

  <div class="top-alert" role="status">
    <div class="container top-alert__inner">
      <span class="pulse-dot" aria-hidden="true"></span>
      <strong>Performance and Quality Assurance Hub</strong>
      <span>Transform reliable evidence into timely action and continuous school improvement.</span>
      <a href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Submit a report</a>
    </div>
  </div>

  <header class="site-header" id="top">
    <div class="container nav-wrap">
      <a class="brand" href="<?= $activePage === 'home' ? '#home' : 'index.html' ?>" aria-label="SDO Davao Oriental SMME home">
        <img src="assets/smme-logo.svg" alt="School Management Monitoring and Evaluation logo" />
        <span class="brand__text">
          <strong>SDO Davao Oriental</strong>
          <small>SMME Portal</small>
        </span>
      </a>

<?php include __DIR__ . '/nav.php'; ?>
    </div>
  </header>
