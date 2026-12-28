SDO DAVAO ORIENTAL — SCHOOL MANAGEMENT MONITORING AND EVALUATION PORTAL
================================================================================

BUILT WITH
CodeIgniter 3.1.13 (PHP 8.2 compatible copy) with a MySQL/MariaDB database for the FAQs and admin accounts.

FILES
- application/controllers/Site.php      Public pages, one method each (title, description, footer links)
- application/controllers/Admin.php     FAQ manager (questions and groups)
- application/controllers/Auth.php      Admin sign-in, sign-out, and password
- application/core/MY_Controller.php    Request limit, and the sign-in check every admin page inherits
- application/config/smme.php           Security limits (login attempts, session length, requests per minute)
- application/config/routes.php         Page addresses (/about, /smea, /faq, ...)
- application/views/pages/              Page content
- application/views/templates/          Shared header, nav, footer, FAQ accordion, and assistance box
- application/views/admin/              Admin screens (styles in assets/admin.css, scripts in assets/admin.js)
- database/smme.sql                     Database tables and the starting FAQs
- assets/styles.css                     Responsive styling
- assets/script.js                      Navigation, filtering, FAQ accordion, animations, and toast messages
- assets/smme-logo.svg                  Editable vector portal mark
- system/                               CodeIgniter core (do not edit)

HOW TO USE
1. Put the folder in the web server root (XAMPP: htdocs/smme) and open http://localhost/smme/.
   Apache needs mod_rewrite and AllowOverride All. The base URL is detected automatically;
   set the APP_BASE_URL environment variable to override it.
2. Connect every resource button that has a data-placeholder attribute to the approved official form, dashboard, shared-drive, database, or contact URL.
3. Add the official SMME focal person, email, telephone number, reporting calendar, and office hours to the FAQs in /admin.
4. Replace sample updates with approved SMEA schedules, advisories, validation activities, technical-assistance visits, and accomplishment reports.
5. Verify all indicators, templates, submission schedules, and documentary requirements against current approved division issuances.

SETTING UP THE DATABASE ON A NEW SERVER
1. Create an empty database, and a MySQL user that has only SELECT, INSERT, UPDATE, and DELETE on it.
2. Import database/smme.sql once.
3. Copy application/config/database.local.example.php to database.local.php and fill in the login.
   That file is git-ignored; never commit it.
4. Create the admin account (next section).

ADMIN ACCOUNTS
- Create an admin, or reset a forgotten password, from a terminal in this folder:
      /Applications/XAMPP/xamppfiles/bin/php index.php tools admin USERNAME
  It prints a one-time password that must be changed at the first sign-in.
- No terminal on the live host? Create the admin on your computer, then copy its row in the
  admin_users table to the live database with phpMyAdmin.
- Sign in at /admin. The public pages do not link to it.

EDITING FAQS
- Each group appears on the FAQ page. SMEA, SBM, SIIF, and SGC also feed the FAQ section of their own page,
  so one edit updates both places.
- "Hide" takes a question off the site without deleting it.

BEFORE GOING LIVE
- Use HTTPS. Outside this computer, admin pages refuse to load over plain HTTP.
- Set APP_BASE_URL to the real address, for example in .htaccess: SetEnv APP_BASE_URL "https://example.gov.ph/"
- Behind a proxy or CDN such as Cloudflare, list its addresses in $config['proxy_ips'] in config.php.
  Otherwise all visitors look like one IP and share the same limits.
- Back up the database regularly; the FAQs now live there.

ADDING A PAGE
1. Create application/views/pages/yourpage.php.
2. Add a yourpage() method in Site.php that calls $this->render('yourpage', array('title' => ..., 'description' => ...)).
3. Add its route in routes.php, and a link in views/templates/nav.php if needed.

RULES THAT KEEP IT SECURE
- Public controllers extend MY_Controller; admin controllers extend Admin_Controller, which requires sign-in.
- Use Query Builder or ? placeholders for SQL. Never join user input into a query.
- Print text with html_escape(), and FAQ answers with faq_answer_html().
- Use form_open() / form_close() so forms carry the CSRF token, and call require_post() in anything that changes data.
- No inline <script>, onclick, <style>, or style="": the Content-Security-Policy in .htaccess blocks them.
  Add new outside sources (fonts, embeds, analytics) to that policy.

NOTES
- Mobile, tablet, and desktop responsive.
- Includes mobile navigation, scroll reveal, searchable monitoring areas, filter buttons, FAQ accordion, toast notifications, and back-to-top control.
- External references point to official DepEd and SDO Davao Oriental pages.
- Review all content, data-privacy requirements, links, and branding approvals before official publication.
