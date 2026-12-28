# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users
- Admins: SMME staff of the Schools Division Office of Davao Oriental who keep the portal's FAQs correct.
- Super Admins: the overseers. They read and search every FAQ but cannot add, change or arrange them, and they run the portal's Settings (reCAPTCHA keys). Requested by the owner, December 28, 2026.
- Visitors of the public portal: school heads, teachers and division personnel looking for SMME, SMEA, SBM, SIIF and SGC guidance.
- Admins work on office computers, tablets and phones alike; no device is secondary (confirmed by the owner).

## Product Purpose
The portal is the access point for school management monitoring and evaluation guidance. The admin area lets staff change the FAQs without touching code. Success is a correct answer reaching the public page quickly, with no doubt about what is live and what is hidden.

## Operating Context
- Everyone signs in from "Admin login" in the public menu, or at /admin. The account's role decides what opens.
- Each group has its own FAQ page (/faq/smea and so on), listed at /faq and in the public menu. One edit to the SMEA, SBM, SIIF or SGC group updates both its FAQ page and that program's own page.
- First sign-in uses a one-time password that must be changed before anything else opens.
- Sessions end after 30 minutes idle or 8 hours.

## Capabilities and Constraints
- CodeIgniter 3, PHP 8.2, MySQL. Plain CSS and JavaScript, no build step.
- Admin screens: Sign in, FAQs (one page per group, opened from a submenu; add, edit, hide, delete, search every group, and reorder by dragging, typing a number or arrows), Account (name, photo, password), Settings (Super Admin only).
- The admin navigation holds only what exists: FAQs with its groups, Account, Settings for Super Admins, View site, Sign out (confirmed).
- Content-Security-Policy forbids inline scripts, inline styles and style attributes. Public pages load fonts from Google Fonts; the admin font is stored in assets/fonts.
- Tables and columns are added by application/models/Schema_model.php on the first visit after an update; nobody runs SQL by hand (requested by the owner, December 28, 2026).
- Forms carry a CSRF token; anything that changes data is a POST.
- Terms: "group", "question", "answer", "Hide/Show", "Admin", "Super Admin".

## Brand Commitments
- The admin keeps the public portal's identity: the shield logo (assets/smme-logo.svg) and its teal and navy (confirmed).
- The admin's typeface is Sora, and its sign-in page follows the layout of the srms-college login (requested by the owner, December 28, 2026). The public pages keep DM Sans and Manrope.
- Admin icons come from Lucide. Notices use Sileo, as in srms-college. Adding, editing and deleting FAQs and groups happen in modals, and the admin fills wide screens (requested by the owner, December 28, 2026).

## Evidence on Hand
- Real FAQ groups and questions in database/smme.sql.
- No usage figures, testimonials or staff names are available; do not invent any.

## Product Principles
1. What is live and what is hidden is always visible.
2. The way to a question is short on any screen size.
3. Show each role only what it can open.
4. Security steps are explained plainly, never hidden.

## Accessibility & Inclusion
Keyboard use, visible focus, labelled controls and readable contrast are already built in and must be preserved.
