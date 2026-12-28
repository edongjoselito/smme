<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="page-hero">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container page-hero__layout">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url() ?>">SMME Portal</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <span aria-current="page">Functions</span>
        </nav>
        <span class="eyebrow eyebrow--light"><span></span> SMME Functions</span>
        <h1>Three functions, one <em>accountability loop.</em></h1>
        <p class="page-hero__lead">
          Every monitoring activity runs through the same loop: gather evidence, validate and evaluate, then feed findings back through technical assistance and follow-up.
        </p>
        <div class="hero__actions">
          <a class="button button--primary" href="#functions">
            See the functions
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          </a>
          <a class="button button--ghost" href="<?= site_url('about') ?>">About SMME</a>
        </div>
      </div>
      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>
    <section class="section about" id="functions">
      <div class="container">
        <div class="section-heading reveal">
          <span class="eyebrow"><span></span> Core functions</span>
          <h2>What the SMME Section does, end to end.</h2>
          <p>Three connected functions carry the mandate: monitor performance, evaluate and assure quality, and convert findings into feedback and technical assistance.</p>
        </div>
      </div>

      <div class="container pillars" >
        <div class="pillar-card reveal">
          <span class="pillar-card__index">01</span>
          <div class="pillar-card__icon">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 16 4-5 4 3 5-8"/></svg>
          </div>
          <h3>Performance Monitoring</h3>
          <p>Track indicators, deliverables, implementation status, learner results, governance practices, and resource use across schools and programs.</p>
        </div>
        <div class="pillar-card reveal">
          <span class="pillar-card__index">02</span>
          <div class="pillar-card__icon">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          </div>
          <h3>Evaluation &amp; Quality Assurance</h3>
          <p>Validate evidence, assess compliance and effectiveness, identify gaps and good practices, and provide findings for management action.</p>
        </div>
        <div class="pillar-card reveal">
          <span class="pillar-card__index">03</span>
          <div class="pillar-card__icon">
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
          </div>
          <h3>Feedback &amp; Technical Assistance</h3>
          <p>Translate findings into recommendations, improvement actions, coaching, follow-up monitoring, and support responsive to school needs.</p>
        </div>
      </div>
    </section>

    <section class="cta-section">
      <div class="container cta-card reveal">
        <div>
          <span class="eyebrow eyebrow--light"><span></span> From evidence to action</span>
          <h2>Functions only matter when they reach the school.</h2>
          <p>The four SMME program pages show where each function is applied—SMEA, SBM, SIIF, and SGC.</p>
        </div>
        <div class="cta-card__actions">
          <a class="button button--white" href="<?= site_url('smea') ?>">Start with SMEA</a>
        </div>
      </div>
    </section>
  </main>
