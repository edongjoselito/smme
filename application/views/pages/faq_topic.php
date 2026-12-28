<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="page-hero">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container page-hero__layout">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url() ?>">SMME Portal</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <a href="<?= site_url('faq') ?>">FAQ</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <span aria-current="page"><?= html_escape($topic->name) ?></span>
        </nav>
        <span class="eyebrow eyebrow--light"><span></span> <?= html_escape($topic->name) ?> FAQ</span>
        <h1><?= html_escape($topic->heading) ?></h1>
<?php if ($topic->description !== ''): ?>
        <p class="page-hero__lead"><?= html_escape($topic->description) ?></p>
<?php endif; ?>
      </div>
      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>

    <nav class="section--compact faq-jump" aria-label="FAQ topics">
      <div class="container filter-pills">
<?php foreach ($topics as $item): ?>
        <a class="filter-pill<?= $item->id === $topic->id ? ' is-active' : '' ?>" href="<?= site_url('faq/'.$item->slug) ?>"<?= $item->id === $topic->id ? ' aria-current="page"' : '' ?>><?= html_escape($item->name) ?></a>
<?php endforeach; ?>
      </div>
    </nav>

    <section class="section faq-topic" id="questions">
      <div class="container faq__layout">
        <div class="section-heading section-heading--left reveal">
          <span class="eyebrow"><span></span> <?= count($faqs) === 1 ? '1 question' : count($faqs).' questions' ?></span>
          <h2>Questions and answers.</h2>
<?php $this->load->view('templates/assist'); ?>
<?php if ($topic->page): ?>
          <a href="<?= site_url($topic->page) ?>" class="text-link">Open the <?= html_escape($topic->name) ?> page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></a>
<?php endif; ?>
        </div>

<?php $this->load->view('templates/faq_accordion', array('faqs' => $faqs)); ?>
      </div>
    </section>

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
