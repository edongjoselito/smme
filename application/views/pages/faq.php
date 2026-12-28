<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="page-hero">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container page-hero__layout">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url() ?>">SMME Portal</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <span aria-current="page">FAQ</span>
        </nav>
        <span class="eyebrow eyebrow--light"><span></span> FAQ &amp; Inquiries</span>
        <h1>Answers for <em>every SMME program.</em></h1>
        <p class="page-hero__lead">
          General SMME guidance plus the most common questions on SMEA, SBM, SIIF, and SGC—submission schedules, evidence requirements, participants, and where results go.
        </p>
        <div class="hero__actions">
          <a class="button button--primary" href="#<?= $groups ? $groups[0]->slug.'-faq' : 'faq-unavailable' ?>">
            Browse the FAQ
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          </a>
          <a class="button button--ghost" href="<?= site_url('resources') ?>">Tools &amp; resources</a>
        </div>
      </div>
      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>

<?php if ($groups): ?>
    <section class="section--compact faq-jump" aria-label="FAQ topics">
      <div class="container filter-pills">
<?php foreach ($groups as $group): ?>
        <a class="filter-pill" href="#<?= $group->slug ?>-faq"><?= html_escape($group->name) ?></a>
<?php endforeach; ?>
      </div>
    </section>

<?php foreach ($groups as $n => $group): ?>
    <section class="section<?= $n % 2 === 0 ? ' faq' : '' ?>" id="<?= $group->slug ?>-faq">
      <div class="container faq__layout">
        <div class="section-heading section-heading--left reveal">
          <span class="eyebrow"><span></span> <?= html_escape($group->name) ?></span>
          <h2><?= html_escape($group->heading) ?></h2>
          <p><?= html_escape($group->description) ?></p>
<?php if ($n === 0) $this->load->view('templates/assist'); ?>
<?php if ($group->page): ?>
          <a href="<?= site_url($group->page) ?>" class="text-link">Open the <?= html_escape($group->name) ?> page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></a>
<?php endif; ?>
        </div>

<?php $this->load->view('templates/faq_accordion', array('faqs' => $group->faqs)); ?>
      </div>
    </section>

<?php endforeach; ?>
<?php else: ?>
    <section class="section faq" id="faq-unavailable">
      <div class="container">
        <p class="empty-state">The FAQ is not available right now. Please try again in a few minutes.</p>
      </div>
    </section>

<?php endif; ?>
    <section class="cta-section">
      <div class="container cta-card reveal">
        <div>
          <span class="eyebrow eyebrow--light"><span></span> From evidence to action</span>
          <h2>Still need a specific answer?</h2>
          <p>Reach out to the SMME focal persons listed above, or encode your concern through your school&rsquo;s DepEd MIS account.</p>
        </div>
        <div class="cta-card__actions">
          <a class="button button--white" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Open DepEd MIS</a>
        </div>
      </div>
    </section>
  </main>
