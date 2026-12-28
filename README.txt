SDO DAVAO ORIENTAL — SCHOOL MANAGEMENT MONITORING AND EVALUATION PORTAL
================================================================================

BUILT WITH
CodeIgniter 3.1.13 (PHP 8.2 compatible copy) with a MySQL/MariaDB database for the FAQs and admin accounts.

FILES
- application/controllers/Site.php      Public pages, one method each (title, description, footer links)
- application/controllers/Admin.php     FAQ manager (questions and groups)
- application/controllers/Auth.php      Admin sign-in, sign-out, and password
- application/controllers/Settings.php  reCAPTCHA keys (Super Admin only)
- application/core/MY_Controller.php    Request limit, and the sign-in check every admin page inherits
- application/models/Schema_model.php   Adds new tables and columns to the database by itself
- application/config/smme.php           Security limits (login attempts, session length, requests per minute)
- application/config/routes.php         Page addresses (/about, /smea, /faq, ...)
- application/views/pages/              Page content
- application/views/templates/          Shared header, nav, footer, FAQ accordion, and assistance box
- application/views/admin/              Admin screens (styles in assets/admin.css, scripts in assets/admin.js,
                                        Lucide icons in icons.php)
- application/views/errors/html/        Error pages (404, 403, 500, ...); all share page.php, styles in assets/error.css
- database/smme.sql                     Database tables and the starting FAQs
- assets/sileo.min.js, sileo.css        The admin's notices, built from build/sileo (only needed to change them)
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
1. Create an empty database, and a MySQL user for it with these rights on that database only:
   SELECT, INSERT, UPDATE, DELETE, and for automatic updates CREATE, ALTER, INDEX, REFERENCES.
2. Import database/smme.sql once.
3. Copy application/config/database.local.example.php to database.local.php and fill in the login.
   That file is git-ignored; never commit it.
4. Create the admin account (next section).

UPDATING A LIVE SITE
- Upload the new files. The first visit adds any missing table or column; nothing needs to be run in phpMyAdmin.
- If the database user may not do that, the public pages keep working and /admin says which rights it needs.
  Where the host does not allow those rights, run the files in database/updates/ by hand, oldest first.
- For developers: a new table or column is a new step in application/models/Schema_model.php.

ADMIN ACCOUNTS
- Each admin can set a name and photo under Account; they appear in the top bar.
- An Admin adds, edits and arranges the FAQs. The Super Admin is the overseer: reads and searches every FAQ but
  cannot change them, and runs Settings, where the reCAPTCHA keys are. So a site needs at least one of each.
- On the live site, a password under 12 characters works once and must then be replaced.
- Create an account, or reset a forgotten password, from a terminal in this folder:
      /Applications/XAMPP/xamppfiles/bin/php index.php tools admin USERNAME
      /Applications/XAMPP/xamppfiles/bin/php index.php tools superadmin USERNAME
  It prints a one-time password that must be changed at the first sign-in.
- No terminal on the live host? Create the admin on your computer, then copy its row in the
  admin_users table to the live database with phpMyAdmin.
- Everyone signs in from the "Admin login" button in the site menu, or at /admin. The account decides what they can open.

GOOGLE RECAPTCHA
- Sign in as Super Admin, open Settings, and save the v2 "I'm not a robot" checkbox keys.
  Then tick the box there once to turn the check on. New keys always need that test.
- On localhost the check is skipped, so development needs no box to tick. Every other address asks for it.
- Add the live domain to the key's domain list in Google's reCAPTCHA console.
- The keys are stored in the settings table, not in the code.
- Locked out by bad keys? From a terminal in this folder: php index.php tools recaptcha_off
  Without a terminal, set recaptcha_on to 0 in the settings table with phpMyAdmin.

EDITING FAQS
- Each group has its own page: in /admin from the menu under "FAQs", and for visitors at /faq/smea, /faq/sbm, and so on.
  /faq lists the groups. A group shows up for visitors once it has a visible question.
- SMEA, SBM, SIIF, and SGC also feed the FAQ section of their own program page, so one edit updates both places.
- To change the order, hold a question anywhere and drag it, type its new number, or use the arrows. It saves at once.
  The arrows beside a group's name move the group in the menus.
- A new question or group goes last unless you pick another Position while adding it.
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
- Print text with html_escape(), and FAQ answers with faq_answer_html(). form_open() does not escape its
  attributes, so text that someone typed needs html_escape() there too.
- Use form_open() / form_close() so forms carry the CSRF token, and call require_post() in anything that changes data.
- No inline <script>, onclick, <style>, or style="": the Content-Security-Policy in .htaccess blocks them.
  Add new outside sources (fonts, embeds, analytics) to that policy.

NOTES
- Mobile, tablet, and desktop responsive.
- Includes mobile navigation, scroll reveal, searchable monitoring areas, filter buttons, FAQ accordion, toast notifications, and back-to-top control.
- External references point to official DepEd and SDO Davao Oriental pages.
- Review all content, data-privacy requirements, links, and branding approvals before official publication.
