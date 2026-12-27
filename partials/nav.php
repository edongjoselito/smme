<?php
$activePage = $activePage ?? 'home';
$programsActive = in_array($activePage, ['smea', 'sbm', 'siif', 'sgc'], true);
?>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation">
        <span></span><span></span><span></span>
      </button>

      <nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation">
        <a href="index.html"<?= $activePage === 'home' ? ' class="is-active"' : '' ?>>Home</a>
        <a href="about.html"<?= $activePage === 'about' ? ' class="is-active"' : '' ?>>About</a>
        <a href="functions.html"<?= $activePage === 'functions' ? ' class="is-active"' : '' ?>>Functions</a>
        <div class="nav-dropdown">
          <button class="nav-dropdown__toggle<?= $programsActive ? ' is-active' : '' ?>" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="programs-menu">Programs <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button>
          <div class="nav-dropdown__menu" id="programs-menu">
            <a href="smea.html"<?= $activePage === 'smea' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--smea">SM</span>
              <span class="nav-menu__text"><strong>SMEA</strong><small>School Monitoring, Evaluation &amp; Adjustment</small></span>
            </a>
            <a href="sbm.html"<?= $activePage === 'sbm' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--sbm">SB</span>
              <span class="nav-menu__text"><strong>SBM</strong><small>School-Based Management</small></span>
            </a>
            <a href="siif.html"<?= $activePage === 'siif' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--siif">SI</span>
              <span class="nav-menu__text"><strong>SIIF</strong><small>School Innovation &amp; Improvement Fund</small></span>
            </a>
            <a href="sgc.html"<?= $activePage === 'sgc' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--sgc">SG</span>
              <span class="nav-menu__text"><strong>SGC</strong><small>School Governance Council</small></span>
            </a>
          </div>
        </div>
        <a href="resources.html"<?= $activePage === 'resources' ? ' class="is-active"' : '' ?>>Resources</a>
        <a href="faq.html"<?= $activePage === 'faq' ? ' class="is-active"' : '' ?>>FAQ</a>
        <a class="button button--small button--primary" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Login to MIS</a>
      </nav>
