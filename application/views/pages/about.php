<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="page-hero">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container page-hero__layout">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url() ?>">SMME Portal</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <span aria-current="page">About SMME</span>
        </nav>
        <span class="eyebrow eyebrow--light"><span></span> About SMME</span>
        <h1>The division&rsquo;s <em>accountability and quality assurance</em> function.</h1>
        <p class="page-hero__lead">
          School Management Monitoring and Evaluation supports the Schools Division Office in determining whether schools and learning centers are meeting standards, implementing policies effectively, and progressing toward agreed education results.
        </p>
        <div class="hero__actions">
          <a class="button button--primary" href="#overview">
            What SMME does
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          </a>
          <a class="button button--ghost" href="<?= site_url('functions') ?>">See SMME functions</a>
        </div>
      </div>
      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>
    <section class="section about" id="overview">
      <div class="container about__layout">
        <div class="section-heading section-heading--left reveal">
          <span class="eyebrow"><span></span> What is SMME?</span>
          <h2>The division&rsquo;s accountability, quality assurance, and school performance monitoring function.</h2>
          <p>
            School Management Monitoring and Evaluation supports the Schools Division Office in determining whether schools and learning centers are meeting standards, implementing policies effectively, and progressing toward agreed education results.
          </p>
          <?php $this->load->view('templates/assist'); ?>
        </div>

        <div class="about__content reveal reveal--delay">
          <p>
            Operating within the School Governance and Operations Division, SMME consolidates evidence, validates implementation, analyzes performance gaps, supports monitoring and evaluation systems, provides feedback, and coordinates technical assistance for continuous improvement.
          </p>
          <div class="policy-note">
            <span class="policy-note__icon">
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h8M8 9h2"/></svg>
            </span>
            <div>
              <strong>Policy foundation</strong>
              <p>Aligned with the Basic Education Monitoring and Evaluation Framework and the enhanced School Improvement Planning and School Report Card process.</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section">
      <div class="container cta-card reveal">
        <div>
          <span class="eyebrow eyebrow--light"><span></span> From evidence to action</span>
          <h2>See how the SMME functions work together.</h2>
          <p>Performance monitoring, evaluation and quality assurance, and feedback and technical assistance—the three functions that carry the mandate.</p>
        </div>
        <div class="cta-card__actions">
          <a class="button button--white" href="<?= site_url('functions') ?>">Explore SMME functions</a>
        </div>
      </div>
    </section>
  </main>
