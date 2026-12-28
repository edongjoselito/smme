<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="page-hero">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container page-hero__layout">
        <nav class="breadcrumb" aria-label="Breadcrumb">
          <a href="<?= site_url() ?>">SMME Portal</a>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          <span aria-current="page">Updates</span>
        </nav>
        <span class="eyebrow eyebrow--light"><span></span> Programs & Updates</span>
        <h1>Performance review that leads to <em>practical school-level action.</em></h1>
        <p class="page-hero__lead">
          SMEA schedules, submission advisories, validation activities, technical-assistance visits, School Report Card presentations, and accomplishment updates.
        </p>
        <div class="hero__actions">
          <a class="button button--primary" href="#updates">
            See updates
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
          </a>
          <a class="button button--ghost" href="<?= site_url('resources') ?>">Tools & resources</a>
        </div>
      </div>
      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>
    <section class="section updates-section" id="updates">
      <div class="container">
        <div class="section-heading reveal">
          <span class="eyebrow"><span></span> Programs &amp; Updates</span>
          <h2>Performance review that leads to practical school-level action.</h2>
          <p>Use this section for SMEA schedules, submission advisories, validation activities, technical-assistance visits, School Report Card presentations, and accomplishment updates.</p>
        </div>

        <div class="updates-layout">
          <article class="featured-update reveal">
            <div class="featured-update__visual partnership-visual">
              <div class="network-graphic" aria-hidden="true">
                <span class="network-center">SMME</span>
                <i class="node node--1"></i><i class="node node--2"></i><i class="node node--3"></i><i class="node node--4"></i>
              </div>
              <div class="featured-update__tag">Featured mechanism</div>
            </div>
            <div class="featured-update__body">
              <div class="meta"><span>Quarterly performance review</span><span>School and division level</span></div>
              <h3>School Monitoring, Evaluation and Adjustment turns data into improvement commitments.</h3>
              <p>Schools review progress against plans and targets, surface implementation issues, identify enabling and hindering factors, and agree on adjustment measures and technical-assistance needs.</p>
              <a href="<?= site_url('smea') ?>" class="text-link">Visit the dedicated SMEA page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></a>
              <a href="https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf" target="_blank" rel="noopener noreferrer" class="text-link">Open the BEMEF policy reference <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14 3h7v7M10 14 21 3"/></svg></a>
            </div>
          </article>

          <div class="update-list">
            <article class="update-card reveal">
              <div class="update-card__date"><strong>SMEA</strong><small>Review</small></div>
              <div>
                <span class="chip chip--teal">Performance</span>
                <h3>Quarterly monitoring and adjustment</h3>
                <p>Consolidate data, compare results against targets, document issues, and track agreed action points.</p>
              </div>
            </article>
            <article class="update-card reveal">
              <div class="update-card__date"><strong>SRC</strong><small>Accountability</small></div>
              <div>
                <span class="chip chip--orange">Communication</span>
                <h3>School Report Card presentation</h3>
                <p>Communicate the school’s context, performance, programs, resource use, and improvement priorities to stakeholders.</p>
              </div>
            </article>
            <article class="update-card reveal">
              <div class="update-card__date"><strong>TA</strong><small>Support</small></div>
              <div>
                <span class="chip chip--purple">Improvement</span>
                <h3>Technical assistance and follow-up</h3>
                <p>Match validated needs with appropriate coaching, tools, referrals, resources, and monitoring arrangements.</p>
              </div>
            </article>
          </div>
        </div>

        <div class="activity-strip reveal">
          <div>
            <span class="chip chip--light">Core evidence sources</span>
            <h3>Use multiple sources to understand both results and the conditions behind them.</h3>
          </div>
          <div class="activity-tags" aria-label="Evidence sources">
            <span>School plans</span>
            <span>Performance indicators</span>
            <span>Program reports</span>
            <span>School visits</span>
            <span>Stakeholder feedback</span>
            <span>Means of verification</span>
          </div>
        </div>
      </div>
    </section>

    <section class="cta-section">
      <div class="container cta-card reveal">
        <div>
          <span class="eyebrow eyebrow--light"><span></span> From evidence to action</span>
          <h2>Encode and update your school&rsquo;s reports through DepEd MIS.</h2>
          <p>SMEA findings and M&E submissions are encoded through your school&rsquo;s DepEd MIS account so they reach the division for review and follow-through.</p>
        </div>
        <div class="cta-card__actions">
          <a class="button button--white" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Open DepEd MIS</a>
        </div>
      </div>
    </section>
  </main>
