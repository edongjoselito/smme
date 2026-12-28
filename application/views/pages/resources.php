<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="page-hero">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container page-hero__layout">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url() ?>">SMME Portal</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <span aria-current="page">Resources</span>
        </nav>
        <span class="eyebrow eyebrow--light"><span></span> SMME Tools & Resources</span>
        <h1>Practical tools for consistent <em>monitoring, analysis, and reporting.</em></h1>
        <p class="page-hero__lead">
          Templates, matrices, evidence files, and official DepEd issuances for school monitoring and evaluation work.
        </p>
        <div class="hero__actions">
          <a class="button button--primary" href="#resources">
            Browse tools
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          </a>
          <a class="button button--ghost" href="<?= site_url('faq') ?>">FAQ & inquiries</a>
        </div>
      </div>
      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>
    <section class="section resources" id="resources">
      <div class="container">
        <div class="section-heading reveal">
          <span class="eyebrow"><span></span> SMME Tools &amp; Resources</span>
          <h2>Practical tools for consistent monitoring, analysis, and reporting.</h2>
          <p>Connect these cards to approved division templates, submission forms, shared drives, dashboards, and evidence repositories.</p>
        </div>

        <div class="tool-grid">
          <article class="tool-card reveal">
            <div class="tool-card__top">
              <span class="tool-icon">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3h7l2 3h9v15H3V3Z"/><path d="M8 13h8M12 9v8"/></svg>
              </span>
              <span class="download-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg></span>
            </div>
            <span class="chip chip--teal">Review tool</span>
            <h3>SMEA Template Package</h3>
            <p>Performance summary, issue and root-cause analysis, adjustment plan, action tracker, minutes, attendance, and presentation templates.</p>
            <button class="text-link button-reset" type="button" data-placeholder="SMEA template folder">Configure download <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
          </article>

          <article class="tool-card reveal">
            <div class="tool-card__top">
              <span class="tool-icon tool-icon--orange">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>
              </span>
              <span class="download-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg></span>
            </div>
            <span class="chip chip--orange">Planning tool</span>
            <h3>M&amp;E Plan and Indicator Matrix</h3>
            <p>Results chain, indicators, definitions, baselines, targets, data sources, frequency, responsible units, and reporting arrangements.</p>
            <button class="text-link button-reset" type="button" data-placeholder="M and E plan and indicator matrix folder">Configure download <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
          </article>

          <article class="tool-card reveal">
            <div class="tool-card__top">
              <span class="tool-icon tool-icon--blue">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 16 4-5 4 3 5-8"/></svg>
              </span>
              <span class="download-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg></span>
            </div>
            <span class="chip chip--blue">Communication tool</span>
            <h3>School Report Card Resources</h3>
            <p>Data organization, stakeholder presentation, accomplishment highlights, resource reporting, school context, and improvement priorities.</p>
            <button class="text-link button-reset" type="button" data-placeholder="School Report Card resources folder">Configure download <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
          </article>

          <article class="tool-card reveal">
            <div class="tool-card__top">
              <span class="tool-icon tool-icon--purple">
                <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
              </span>
              <span class="download-icon"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"/></svg></span>
            </div>
            <span class="chip chip--purple">Support tool</span>
            <h3>Technical Assistance Action Plan</h3>
            <p>Validated need, desired result, intervention, responsible persons, schedule, resources, evidence of completion, and effectiveness review.</p>
            <button class="text-link button-reset" type="button" data-placeholder="Technical assistance action plan folder">Configure download <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
          </article>
        </div>

        <div class="policy-links reveal" aria-label="Official policy references">
          <a href="https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf" target="_blank" rel="noopener noreferrer"><strong>DepEd Order No. 29, s. 2022</strong><span>Basic Education Monitoring and Evaluation Framework</span></a>
          <a href="https://www.deped.gov.ph/wp-content/uploads/2015/09/DO_s2015_44_0.pdf" target="_blank" rel="noopener noreferrer"><strong>DepEd Order No. 44, s. 2015</strong><span>Enhanced SIP Process and School Report Card</span></a>
          <a href="https://www.deped.gov.ph/wp-content/uploads/2015/02/DO_s2015_02.pdf" target="_blank" rel="noopener noreferrer"><strong>DepEd Order No. 2, s. 2015</strong><span>Results-Based Performance Management System</span></a>
        </div>
      </div>
    </section>

    <section class="cta-section">
      <div class="container cta-card reveal">
        <div>
          <span class="eyebrow eyebrow--light"><span></span> From evidence to action</span>
          <h2>Submissions and encoding happen in DepEd MIS.</h2>
          <p>Use your school&rsquo;s DepEd MIS account to encode and update SMEA results and other M&E submissions.</p>
        </div>
        <div class="cta-card__actions">
          <a class="button button--white" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Open DepEd MIS</a>
        </div>
      </div>
    </section>
  </main>
