-- SMME portal database: tables plus the starting FAQ content.
--
-- Import ONCE into an empty database (phpMyAdmin > Import, or the mysql client).
-- It contains no admin account; create one afterwards, see README.txt.

SET NAMES utf8mb4;

CREATE TABLE admin_users (
  id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username             VARCHAR(60)  NOT NULL,
  password_hash        VARCHAR(255) NOT NULL,
  -- super_admin can also open Settings.
  role                 ENUM('admin', 'super_admin') NOT NULL DEFAULT 'admin',
  must_change_password TINYINT(1)   NOT NULL DEFAULT 1,
  is_active            TINYINT(1)   NOT NULL DEFAULT 1,
  -- Raised on every password change; sessions opened before that stop working.
  session_version      INT UNSIGNED NOT NULL DEFAULT 1,
  last_login_at        DATETIME     NULL,
  last_login_ip        VARCHAR(45)  NULL,
  created_at           DATETIME     NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admin_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Names and photos of the admins, set in /admin/account.
CREATE TABLE admin_profiles (
  admin_id  INT UNSIGNED NOT NULL,
  full_name VARCHAR(80)  NOT NULL DEFAULT '',
  -- A small square JPEG, made from whatever was uploaded.
  photo     MEDIUMBLOB   NULL,
  photo_at  DATETIME     NULL,
  PRIMARY KEY (admin_id),
  CONSTRAINT fk_profile_admin FOREIGN KEY (admin_id) REFERENCES admin_users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE faq_groups (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug        VARCHAR(60)  NOT NULL,
  name        VARCHAR(60)  NOT NULL,
  heading     VARCHAR(160) NOT NULL,
  description VARCHAR(400) NOT NULL DEFAULT '',
  -- Program page that also shows this group (smea, sbm, siif, sgc), or NULL.
  page        VARCHAR(20)  NULL,
  sort_order  INT          NOT NULL DEFAULT 0,
  created_at  DATETIME     NOT NULL,
  updated_at  DATETIME     NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_group_slug (slug),
  UNIQUE KEY uq_group_page (page)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE faqs (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  group_id     INT UNSIGNED NOT NULL,
  question     VARCHAR(255) NOT NULL,
  -- Plain text with light formatting: **bold**, *italic*, [text](url), "- " lists.
  answer       TEXT         NOT NULL,
  sort_order   INT          NOT NULL DEFAULT 0,
  is_published TINYINT(1)   NOT NULL DEFAULT 1,
  created_at   DATETIME     NOT NULL,
  updated_at   DATETIME     NOT NULL,
  PRIMARY KEY (id),
  KEY ix_faq_group_order (group_id, sort_order),
  CONSTRAINT fk_faq_group FOREIGN KEY (group_id) REFERENCES faq_groups (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Settings the Super Admin changes in /admin/settings, such as reCAPTCHA keys.
CREATE TABLE settings (
  name       VARCHAR(60)  NOT NULL,
  value      VARCHAR(255) NOT NULL,
  updated_at DATETIME     NOT NULL,
  PRIMARY KEY (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- CodeIgniter's session table (sess_driver = database).
CREATE TABLE ci_sessions (
  id           VARCHAR(128) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  ip_address   VARCHAR(45)  NOT NULL,
  `timestamp`  INT UNSIGNED NOT NULL DEFAULT 0,
  data         BLOB         NOT NULL,
  PRIMARY KEY (id),
  KEY ix_sessions_timestamp (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Request and login counters. The bucket is a hash, so no visitor IP is stored.
CREATE TABLE rate_limits (
  bucket     CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  hits       INT UNSIGNED NOT NULL DEFAULT 1,
  expires_at INT UNSIGNED NOT NULL,
  PRIMARY KEY (bucket),
  KEY ix_rate_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO faq_groups (id, slug, name, heading, description, page, sort_order, created_at, updated_at) VALUES
(1, 'general', 'General SMME', 'Working with the SMME Section.', 'What SMME does, what counts as acceptable evidence, how to respond to findings, and how to request technical assistance.', NULL, 1, NOW(), NOW()),
(2, 'smea', 'SMEA', 'School Monitoring, Evaluation and Adjustment.', 'Common questions on the quarterly school-level review—when it happens, who joins, what to prepare, and where the results go.', 'smea', 2, NOW(), NOW()),
(3, 'sbm', 'SBM', 'School-Based Management.', 'The annual self-assessment under the revised SBM system—timing, degrees of manifestation, participants, and results.', 'sbm', 3, NOW(), NOW()),
(4, 'siif', 'SIIF', 'School Innovation and Improvement Fund.', 'Eligibility, allowable costs, the school innovation team, and how the fund is monitored and reported.', 'siif', 4, NOW(), NOW()),
(5, 'sgc', 'SGC', 'School Governance Council.', 'Membership, the council’s advisory role, meeting requirements, and the records schools should keep.', 'sgc', 5, NOW(), NOW());

INSERT INTO faqs (group_id, question, answer, sort_order, is_published, created_at, updated_at) VALUES
(1, 'What does the SMME Section do?',
 'SMME supports school performance monitoring, quality assurance, policy and standards compliance, evaluation, evidence analysis, feedback, technical assistance, and follow-up of improvement actions.',
 1, 1, NOW(), NOW()),
(1, 'What is the purpose of SMEA?',
 'SMEA provides a structured venue to review progress, analyze performance gaps and implementation issues, agree on adjustment measures, identify technical-assistance needs, and track management commitments.',
 2, 1, NOW(), NOW()),
(1, 'What makes monitoring evidence acceptable?',
 'Evidence should be relevant to the indicator, complete, accurate, timely, internally consistent, traceable to an approved source, and supported by appropriate means of verification.',
 3, 1, NOW(), NOW()),
(1, 'How should schools respond to monitoring findings?',
 'Schools should validate the finding, determine the underlying cause, define a specific corrective or improvement action, assign responsibility and timeline, identify required support, and submit evidence of completion and effectiveness.',
 4, 1, NOW(), NOW()),
(1, 'How can a school request technical assistance?',
 'Provide a concise description of the performance gap, supporting evidence, previous actions, requested expertise or support, expected result, target beneficiaries, and preferred schedule through the approved division channel.',
 5, 1, NOW(), NOW()),
(2, 'How often is SMEA conducted?',
 'SMEA is conducted quarterly and at year-end, consistent with the quarterly Program Implementation Review required by the Basic Education Monitoring and Evaluation Framework. The division sets the exact calendar through memoranda.',
 1, 1, NOW(), NOW()),
(2, 'Is SMEA the same as PIR or QPIR?',
 'SMEA is the field name used by regions and divisions for the school-level periodic review mandated nationally as the quarterly Program Implementation Review under [DO 29, s. 2022](https://www.deped.gov.ph/wp-content/uploads/2022/06/DO_s2022_029-corrected-copy.pdf) (BEMEF) and the Quarterly Program Implementation Review referenced in BEDP 2030 under [DO 24, s. 2022](https://www.deped.gov.ph/wp-content/uploads/2022/05/DO_s2022_024.pdf).',
 2, 1, NOW(), NOW()),
(2, 'Who participates in SMEA?',
 'The school head leads as the owner of the school M&E system, supported by the School Planning Team, teaching personnel, and stakeholders, in line with the participatory planning approach of the enhanced SIP process.',
 3, 1, NOW(), NOW()),
(2, 'What documents should be prepared?',
 'The SIP and AIP, quarterly physical and financial accomplishment data, school indicator results, the [School Report Card](https://www.deped.gov.ph/wp-content/uploads/2015/09/DO_s2015_44_0.pdf "DO 44, s. 2015 — SIP Guidebook annexes include the School Report Card template with sample details"), means of verification, the Project Monitoring Report Form, and the previous SMEA minutes and action tracker.',
 4, 1, NOW(), NOW()),
(2, 'Where do SMEA results go?',
 'Results feed the adjusted AIP, technical-assistance requests, and School Report Card reporting. The division SMME consolidates submissions to inform technical-assistance planning and management decisions.',
 5, 1, NOW(), NOW()),
(3, 'When is the SBM self-assessment conducted?',
 'During the fourth grading period of the current school year, following the timeline set by the annual division memorandum—from accomplishing the checklist to division submission.',
 1, 1, NOW(), NOW()),
(3, 'What are the four degrees of manifestation?',
 'Each indicator is rated as *always manifested* (consistently observed at all times), *frequently manifested* (most of the time), *rarely manifested* (sometimes), or *not yet manifested* (neither observed nor achieved). Schools endeavor to reach the frequently or always levels.',
 2, 1, NOW(), NOW()),
(3, 'How is SBM different from SMEA?',
 'SBM is the governance practice—how schools exercise decentralized authority. SMEA is the periodic review mechanism that monitors whether SBM-driven plans (SIP/AIP) are delivered and adjusts them. SBM self-assessment feeds the same improvement and technical-assistance loop.',
 3, 1, NOW(), NOW()),
(3, 'Who participates in the self-assessment?',
 'The school head facilitates, with internal stakeholders (teachers, personnel, learners) and external stakeholders (PTA, barangay, LGU, partners) analyzing observed practices and achieved learning outcomes together.',
 4, 1, NOW(), NOW()),
(3, 'What happens to the self-assessment results?',
 'Results inform the school''s improvement priorities and are consolidated by the division to craft the Division Technical Assistance Plan for the following school year.',
 5, 1, NOW(), NOW()),
(4, 'Which schools are eligible for SIIF?',
 'Eligible non-implementing unit public elementary, junior high, and senior high schools as listed in the annexes of the fiscal year''s memorandum. For FY 2026, no recipient school receives less than ₱50,000.',
 1, 1, NOW(), NOW()),
(4, 'What can the fund pay for?',
 'School-designed innovation and improvement activities in the school''s approved SIIF Plan—aligned with the SIP and AIP and directed at improving literacy and numeracy outcomes—subject to the allowable expenses in the governing memorandum.',
 2, 1, NOW(), NOW()),
(4, 'Who manages SIIF inside the school?',
 'The School Innovation and Improvement Team (SIIT), led by the school head with selected teachers, the Administrative Officer II, and the Planning Officer—responsible for planning, implementation, liquidation, and documentation.',
 3, 1, NOW(), NOW()),
(4, 'How is SIIF monitored and reported?',
 'School heads accomplish the SIIF Online Monitoring Tool in the InsightED platform every quarter and submit quarterly physical and financial reports to the division, which validates utilization and provides technical assistance.',
 4, 1, NOW(), NOW()),
(4, 'Is SIIF governed by a DepEd Order?',
 'No. SIIF is governed by DepEd Memoranda issued per fiscal year—[DM 073, s. 2025](https://www.deped.gov.ph/wp-content/uploads/DM_s2025_073r.pdf) for FY 2025 and [DM 048, s. 2026](https://www.deped.gov.ph/wp-content/uploads/DM_s2026_048r.pdf) for FY 2026—plus division implementing guidelines.',
 5, 1, NOW(), NOW()),
(5, 'Who sits on the School Governance Council?',
 'Seven to fifteen voting members drawn from internal and external stakeholders—learners, parents, teachers, and community representatives—with four ex-officio members. The school head is not a council member but designates one of the two co-chairpersons.',
 1, 1, NOW(), NOW()),
(5, 'Does the SGC manage the school?',
 'No. The council advises and coordinates; it does not manage the school or sign official transactions. Its recommendations go to the school head, who decides and explains any recommendation not approved in full.',
 2, 1, NOW(), NOW()),
(5, 'How often must the SGC meet?',
 'At minimum once every quarter, plus special meetings when urgent matters arise. Attendance and minutes are documented for monitoring purposes.',
 3, 1, NOW(), NOW()),
(5, 'How does the SGC relate to SBM and the SIP?',
 'The SGC is the stakeholder voice inside school-based management: it reviews SIP and AIP progress, hears School Report Card evidence, and channels stakeholder feedback into planning and technical-assistance discussions.',
 4, 1, NOW(), NOW()),
(5, 'What evidence should schools keep on SGC work?',
 'The constitution and by-laws, election records, quarterly meeting minutes and attendance, recommendations submitted to the school head, and documentation of actions taken and reports to stakeholders.',
 5, 1, NOW(), NOW());
