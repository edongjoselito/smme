<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
  <main id="main-content">
    <section class="hero" id="home">
      <div class="hero__grid-pattern" aria-hidden="true"></div>
      <div class="container hero__layout">
        <div class="hero__content reveal">
          <div class="eyebrow"><span></span> Measure. Learn. Improve.</div>
          <h1>Evidence today builds <em>better schools tomorrow.</em></h1>
          <p class="hero__lead">
            Welcome to the Schools Division of Davao Oriental School Management Monitoring and Evaluation portal—your central access point for school performance monitoring, quality assurance, SMEA, technical assistance, and improvement resources.
          </p>
          <div class="hero__actions">
            <a class="button button--primary" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">
              Submit monitoring data
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
            </a>
            <a class="button button--ghost" href="<?= site_url('resources') ?>">Open SMME resources</a>
          </div>
          <div class="hero__trust">
            <div class="trust-item">
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m7 16 4-5 4 3 5-8"/></svg>
              <span><strong>Evidence-based decisions</strong><small>Accurate data, analysis, and feedback</small></span>
            </div>
            <div class="trust-item">
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 12 2 2 4-4"/><path d="M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20Z"/></svg>
              <span><strong>Continuous improvement</strong><small>Monitor, evaluate, adjust, and sustain</small></span>
            </div>
          </div>
        </div>

        <div class="hero__visual reveal reveal--delay">
          <div class="status-card status-card--main">
            <div class="status-card__header">
              <div>
                <span class="status-label">Performance dashboard</span>
                <h2>SMME at a glance</h2>
              </div>
              <span class="live-badge"><i></i> Portal ready</span>
            </div>

            <div class="status-grid">
              <a class="status-tile" href="#monitoring-areas">
                <span class="icon-box icon-box--teal">
                  <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M7 16V9M12 16V5M17 16v-4"/></svg>
                </span>
                <strong>School performance</strong>
                <small>Indicators, targets, outputs, and outcomes</small>
              </a>
              <a class="status-tile" href="<?= site_url('smea') ?>">
                <span class="icon-box icon-box--orange">
                  <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M20 7h-3V4M4 17h3v3"/><path d="M17 4a8 8 0 0 0-12 3M7 20a8 8 0 0 0 12-3"/></svg>
                </span>
                <strong>SMEA cycle</strong>
                <small>Monitoring, evaluation, and adjustment</small>
              </a>
              <a class="status-tile" href="<?= site_url('resources') ?>">
                <span class="icon-box icon-box--blue">
                  <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M8 13h8M8 17h6"/></svg>
                </span>
                <strong>Reports and tools</strong>
                <small>Templates, matrices, and evidence files</small>
              </a>
              <a class="status-tile" href="<?= site_url('smea') ?>">
                <span class="icon-box icon-box--purple">
                  <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
                </span>
                <strong>Technical assistance</strong>
                <small>Feedback, coaching, and follow-through</small>
              </a>
            </div>
          </div>

          <div class="floating-card floating-card--weather">
            <span class="floating-card__icon">
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg>
            </span>
            <span><strong>Reliable evidence</strong><small>Verified and actionable</small></span>
          </div>
          <div class="floating-card floating-card--hazard">
            <span class="floating-card__icon">
              <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="9"/></svg>
            </span>
            <span><strong>Improvement focus</strong><small>Review · Adjust · Sustain</small></span>
          </div>
        </div>
      </div>

      <div class="hero__wave" aria-hidden="true">
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none"><path d="M0,55 C260,130 430,10 720,55 C1000,98 1170,5 1440,55 L1440,110 L0,110 Z"/></svg>
      </div>
    </section>

    <section class="quick-actions section--compact" aria-label="Quick access">
      <div class="container quick-actions__grid">
        <a href="https://depedmis.com" target="_blank" rel="noopener noreferrer" class="quick-link reveal">
          <span class="quick-link__number">01</span>
          <span><strong>Submit M&amp;E report</strong><small>Upload approved school or division evidence</small></span>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <a href="<?= site_url('smea') ?>" class="quick-link reveal">
          <span class="quick-link__number">02</span>
          <span><strong>Review the SMEA cycle</strong><small>Follow the monitoring-to-adjustment workflow</small></span>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <a href="<?= site_url('resources') ?>" class="quick-link reveal">
          <span class="quick-link__number">03</span>
          <span><strong>Forms and templates</strong><small>Tools for data collection and reporting</small></span>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
        </a>
        <a href="https://depeddavor.com/memo/" target="_blank" rel="noopener noreferrer" class="quick-link reveal">
          <span class="quick-link__number">04</span>
          <span><strong>Division issuances</strong><small>Open the official memorandum page</small></span>
          <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
        </a>
      </div>
    </section>

    <section class="section" id="programs">
      <div class="container">
        <div class="section-heading reveal">
          <span class="eyebrow"><span></span> SMME Programs</span>
          <h2>Four programs that carry school improvement.</h2>
          <p>Each program has a dedicated page with its process, legal bases, DepEd issuances, and monitoring arrangements.</p>
        </div>

        <div class="program-grid">
          <a href="<?= site_url('smea') ?>" class="pillar-card program-card reveal">
            <span class="nav-menu__chip nav-menu__chip--smea">SM</span>
            <h3>SMEA</h3>
            <p>School Monitoring, Evaluation and Adjustment—the periodic review where schools check plans against results and agree on adjustments.</p>
            <span class="program-card__go">Open page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
          </a>
          <a href="<?= site_url('sbm') ?>" class="pillar-card program-card reveal">
            <span class="nav-menu__chip nav-menu__chip--sbm">SB</span>
            <h3>SBM</h3>
            <p>School-Based Management—the annual self-assessment of a school&rsquo;s capacity to run itself across six dimensions and 42 indicators.</p>
            <span class="program-card__go">Open page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
          </a>
          <a href="<?= site_url('siif') ?>" class="pillar-card program-card reveal">
            <span class="nav-menu__chip nav-menu__chip--siif">SI</span>
            <h3>SIIF</h3>
            <p>School Innovation and Improvement Fund—funding released directly to schools for their own literacy and numeracy projects.</p>
            <span class="program-card__go">Open page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
          </a>
          <a href="<?= site_url('sgc') ?>" class="pillar-card program-card reveal">
            <span class="nav-menu__chip nav-menu__chip--sgc">SG</span>
            <h3>SGC</h3>
            <p>School Governance Council—the shared-governance body that brings parents, learners, and community into school decisions.</p>
            <span class="program-card__go">Open page <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
          </a>
        </div>
      </div>
    </section>

    <section class="section agencies" id="monitoring-areas">
      <div class="container">
        <div class="section-heading section-heading--left reveal">
          <span class="eyebrow"><span></span> Monitoring Areas</span>
          <h2>A balanced view of school performance and governance.</h2>
          <p>Search common monitoring areas. Final indicators, data definitions, sources, and frequency should follow approved division and national tools.</p>
        </div>

        <div class="resource-toolbar reveal">
          <label class="search-box">
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <span class="sr-only">Search monitoring areas</span>
            <input id="agency-search" type="search" placeholder="Search indicator, result area, or evidence…" autocomplete="off" />
          </label>
          <div class="filter-pills" role="group" aria-label="Filter monitoring areas">
            <button class="filter-pill is-active" type="button" data-filter="all">All</button>
            <button class="filter-pill" type="button" data-filter="results">Results</button>
            <button class="filter-pill" type="button" data-filter="governance">Governance</button>
            <button class="filter-pill" type="button" data-filter="operations">Operations</button>
          </div>
        </div>

        <div class="agency-grid" id="agency-grid">
          <article class="agency-card reveal" data-category="results" data-search="access participation enrollment attendance completion dropout retention transition">
            <span class="agency-mark">ACC</span>
            <div><h3>Access &amp; Participation</h3><p>Enrollment, attendance, retention, completion, transition, and inclusion of priority learner groups.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a4 4 0 0 1 4-4h6a4 4 0 0 1 4 4v2M16 11h6M19 8v6"/></svg>
          </article>
          <article class="agency-card reveal" data-category="results" data-search="quality learning outcomes achievement literacy numeracy assessment proficiency">
            <span class="agency-mark">LRN</span>
            <div><h3>Learning Outcomes</h3><p>Assessment results, literacy, numeracy, proficiency, learning recovery, and achievement of curriculum expectations.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 6 12 2l10 4-10 4L2 6Z"/><path d="M6 8v6c3 3 9 3 12 0V8"/></svg>
          </article>
          <article class="agency-card reveal" data-category="results governance" data-search="equity inclusion gender disability indigenous peoples disadvantaged learners child protection">
            <span class="agency-mark">EQU</span>
            <div><h3>Equity &amp; Inclusion</h3><p>Participation and outcomes of disadvantaged groups, reasonable support, child protection, and equitable access to services.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 3v18M5 7h14M7 7l-3 6h6L7 7Zm10 0-3 6h6l-3-6Z"/></svg>
          </article>
          <article class="agency-card reveal" data-category="governance" data-search="school based management governance leadership school improvement plan annual implementation plan">
            <span class="agency-mark">SBM</span>
            <div><h3>School Governance &amp; Planning</h3><p>Leadership, participatory governance, SIP and AIP implementation, decision-making, accountability, and stakeholder engagement.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6"/></svg>
          </article>
          <article class="agency-card reveal" data-category="governance operations" data-search="policy compliance standards permits recognition quality assurance school operations">
            <span class="agency-mark">QAS</span>
            <div><h3>Standards &amp; Policy Compliance</h3><p>Implementation of policies, adherence to standards, documentary compliance, validation findings, and corrective action status.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          </article>
          <article class="agency-card reveal" data-category="operations" data-search="resources finance mooe personnel facilities learning resources ict utilization efficiency">
            <span class="agency-mark">RES</span>
            <div><h3>Resource Management</h3><p>Personnel, funds, facilities, equipment, ICT, learning resources, utilization, availability, and operational efficiency.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M7 8h10M7 12h10M7 16h6"/></svg>
          </article>
          <article class="agency-card reveal" data-category="operations" data-search="program projects activities implementation outputs milestones beneficiaries budget accomplishment">
            <span class="agency-mark">PPA</span>
            <div><h3>Program Implementation</h3><p>Timeliness, reach, outputs, budget use, implementation quality, issues, outcomes, and sustainability of programs and projects.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M8 2v4M16 2v4M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg>
          </article>
          <article class="agency-card reveal" data-category="governance operations" data-search="technical assistance feedback recommendations action plan follow up improvement innovation good practice">
            <span class="agency-mark">TA</span>
            <div><h3>Improvement Actions &amp; TA</h3><p>Responsiveness of action plans, technical-assistance delivery, closure of findings, innovations, and sustained good practices.</p></div>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M21 15a4 4 0 0 1-4 4H8l-5 3V7a4 4 0 0 1 4-4h10a4 4 0 0 1 4 4v8Z"/><path d="M8 9h8M8 13h5"/></svg>
          </article>
        </div>
        <p class="empty-state" id="agency-empty" hidden>No matching monitoring area was found.</p>
      </div>
    </section>

    <section class="cta-section">
      <div class="container cta-card reveal">
        <div>
          <span class="eyebrow eyebrow--light"><span></span> From evidence to action</span>
          <h2>Make every monitoring activity produce a decision, an owner, and a measurable next step.</h2>
          <p>Use verified evidence to focus support, strengthen accountability, communicate results, and sustain effective school practices.</p>
        </div>
        <div class="cta-card__actions">
          <a class="button button--white" href="https://depedmis.com" target="_blank" rel="noopener noreferrer">Submission channels</a>
        </div>
      </div>
    </section>
  </main>
