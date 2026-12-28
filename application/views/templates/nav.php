<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$programsActive = in_array($active, ['smea', 'sbm', 'siif', 'sgc'], true);
?>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" aria-label="Open navigation">
        <span></span><span></span><span></span>
      </button>

      <nav class="primary-nav" id="primary-navigation" aria-label="Primary navigation">
        <a href="<?= site_url() ?>"<?= $active === 'home' ? ' class="is-active"' : '' ?>>Home</a>
        <a href="<?= site_url('about') ?>"<?= $active === 'about' ? ' class="is-active"' : '' ?>>About</a>
        <a href="<?= site_url('functions') ?>"<?= $active === 'functions' ? ' class="is-active"' : '' ?>>Functions</a>
        <div class="nav-dropdown">
          <button class="nav-dropdown__toggle<?= $programsActive ? ' is-active' : '' ?>" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="programs-menu">Programs <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button>
          <div class="nav-dropdown__menu" id="programs-menu">
            <a href="<?= site_url('smea') ?>"<?= $active === 'smea' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--smea">SM</span>
              <span class="nav-menu__text"><strong>SMEA</strong><small>School Monitoring, Evaluation &amp; Adjustment</small></span>
            </a>
            <a href="<?= site_url('sbm') ?>"<?= $active === 'sbm' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--sbm">SB</span>
              <span class="nav-menu__text"><strong>SBM</strong><small>School-Based Management</small></span>
            </a>
            <a href="<?= site_url('siif') ?>"<?= $active === 'siif' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--siif">SI</span>
              <span class="nav-menu__text"><strong>SIIF</strong><small>School Innovation &amp; Improvement Fund</small></span>
            </a>
            <a href="<?= site_url('sgc') ?>"<?= $active === 'sgc' ? ' class="is-active"' : '' ?>>
              <span class="nav-menu__chip nav-menu__chip--sgc">SG</span>
              <span class="nav-menu__text"><strong>SGC</strong><small>School Governance Council</small></span>
            </a>
          </div>
        </div>
        <a href="<?= site_url('resources') ?>"<?= $active === 'resources' ? ' class="is-active"' : '' ?>>Resources</a>
<?php if ($topics): ?>
        <div class="nav-dropdown">
          <button class="nav-dropdown__toggle<?= $active === 'faq' ? ' is-active' : '' ?>" type="button" aria-expanded="false" aria-haspopup="true" aria-controls="faq-menu">FAQ <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button>
          <div class="nav-dropdown__menu nav-dropdown__menu--list" id="faq-menu">
<?php foreach ($topics as $item): $here = $topic && $topic->id === $item->id; ?>
            <a href="<?= site_url('faq/'.$item->slug) ?>"<?= $here ? ' class="is-active" aria-current="page"' : '' ?>><?= html_escape($item->name) ?></a>
<?php endforeach; ?>
            <a href="<?= site_url('faq') ?>"<?= $active === 'faq' && ! $topic ? ' class="is-active" aria-current="page"' : '' ?>>All topics</a>
          </div>
        </div>
<?php else: ?>
        <a href="<?= site_url('faq') ?>"<?= $active === 'faq' ? ' class="is-active"' : '' ?>>FAQ</a>
<?php endif; ?>
        <a class="button button--small button--outline" href="<?= site_url('admin') ?>" rel="nofollow">Admin login</a>
        <a class="button button--small button--primary" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Login to MIS</a>
      </nav>
