---
version: 1
slug: "application-views-admin-header-php"
primary_target: "application/views/admin/header.php"
related_targets: ["application/views/admin/login.php","application/views/admin/group.php","assets/admin.css"]
---

# Admin area (sign in, FAQs, Settings, Account)

Scope: the whole signed-in shell and the sign-in page. Mode: Operate. Audience: SMME Admins and Super Admins on office computers, tablets and phones alike. Job: keep the portal's FAQs correct and know what is live. Constraints: PRODUCT.md; the portal's logo, teal and navy stay; the sign-in page follows the srms-college login (brand panel left, floating-label form right, eye icon); the navigation holds only what exists; no inline scripts or styles.

## Direction contract

- **THESIS:** Top bar and sidebar are one teal frame holding one white sheet of work. It refuses the grey dashboard with a separate header and sidebar.
- **OWN-WORLD:** The portal's navy-to-teal field as the frame, a white sheet, teal for the open tab and main action, amber only for "Hidden". Sora throughout (owner request; replaces Manrope and DM Sans).
- **STORY:** Staff see one FAQ group at a time in the order visitors see it, what is hidden, and change it in one step.
- **FIRST VIEWPORT:** Brand, search and signed-in name across the top; sidebar at left with the groups as a submenu under FAQs, the open one running into the sheet; in the sheet: the group's name, Edit group, Add question at top right, then the numbered questions, which can be dragged or renumbered. Up to 900px the sidebar is a bar at the bottom and the groups are tabs in the sheet.
- **FORM:** Framed sheet with one page per group (owner request, December 28, 2026; replaces group tabs on computers); position 4 on the ordered list, the dealt lead; seed:744708b207f7151c. Chosen by the owner from three working drafts ("Draft 2: Framed sheet").
- **FINISH:** "unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance".
