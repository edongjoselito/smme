<?php
$activePage = $activePage ?? 'home';
$footerRefs = $footerRefs ?? [
    ['https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf', 'Basic Education M&E Framework'],
    ['https://www.deped.gov.ph/wp-content/uploads/2015/09/DO_s2015_44_0.pdf', 'SIP and School Report Card'],
];
?>
  <footer class="site-footer">
    <div class="container footer-grid">
      <div class="footer-brand">
        <a class="brand brand--footer" href="<?= $activePage === 'home' ? '#top' : 'index.html' ?>">
          <img src="assets/smme-logo.svg" alt="" />
          <span class="brand__text"><strong>SDO Davao Oriental</strong><small>School Management Monitoring and Evaluation</small></span>
        </a>
        <p>Measure. Learn. Improve.</p>
      </div>
      <div>
        <h3>Portal</h3>
        <a href="about.html">About SMME</a>
        <a href="smea.html">SMEA</a>
        <a href="sbm.html">SBM</a>
        <a href="siif.html">SIIF</a>
        <a href="sgc.html">SGC</a>
        <a href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Reporting</a>
        <a href="resources.html">Resources</a>
      </div>
      <div>
        <h3>Official References</h3>
<?php foreach ($footerRefs as [$url, $label]): ?>
        <a href="<?= $url ?>" target="_blank" rel="noopener noreferrer"><?= $label ?></a>
<?php endforeach; ?>
        <a href="https://depeddavor.com/memo/" target="_blank" rel="noopener noreferrer">Division Memoranda</a>
        <a href="https://depeddavor.com/" target="_blank" rel="noopener noreferrer">SDO Davao Oriental</a>
      </div>
      <div>
        <h3>Division Office</h3>
        <p>Government Center, Dahican<br />City of Mati, Davao Oriental</p>
        <a href="faq.html">FAQ &amp; Inquiries</a>
      </div>
    </div>
    <div class="container footer-bottom">
      <p>© <span id="current-year"></span> Schools Division of Davao Oriental SMME Portal.</p>
      <p>Website concept. Replace placeholder forms, schedules, contact details, and resource links with approved official destinations before publication.</p>
    </div>
  </footer>
