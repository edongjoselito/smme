SDO DAVAO ORIENTAL — SCHOOL MANAGEMENT MONITORING AND EVALUATION PORTAL
================================================================================

FILES
- index.html                Main website
- assets/styles.css         Responsive styling
- assets/script.js          Navigation, filtering, FAQ accordion, animations, and toast messages
- assets/smme-logo.svg      Editable vector portal mark

HOW TO USE
1. Extract the folder to your web server.
2. Open index.html in a browser.
3. Replace every button marked "Configure..." with the approved official form, dashboard, shared-drive, database, or contact URL.
4. Add the official SMME focal person, email, telephone number, reporting calendar, and office hours in the FAQ section.
5. Replace sample updates with approved SMEA schedules, advisories, validation activities, technical-assistance visits, and accomplishment reports.
6. Verify all indicators, templates, submission schedules, and documentary requirements against current approved division issuances.

CODEIGNITER 3
- Copy the assets folder to /assets/smme/.
- Move index.html markup into a view such as application/views/smme/index.php.
- Change asset paths to <?= base_url('assets/smme/styles.css'); ?> and <?= base_url('assets/smme/script.js'); ?>.
- Replace static update cards, monitoring areas, resources, and report links with controller/model data.
- Connect the report buttons to authenticated forms if submissions contain non-public school information.

NOTES
- Mobile, tablet, and desktop responsive.
- Includes mobile navigation, scroll reveal, searchable monitoring areas, filter buttons, FAQ accordion, toast notifications, and back-to-top control.
- External references point to official DepEd and SDO Davao Oriental pages.
- Review all content, data-privacy requirements, links, and branding approvals before official publication.
