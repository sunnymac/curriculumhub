# Architecture and schema

Entry `curriculumhub.php` registers activation and includes model, admin, migration and public modules. `includes/model.php` is the server authority for validation and writes. `includes/admin.php` exposes an administrator-only AJAX action, nonce checked. `includes/public.php` exposes `[curriculumhub]`, a read-only REST route `/wp-json/curriculumhub/v1/curriculum`, and opt-in old-page redirects. `includes/migration.php` parses fixed institutional HTML sources; arbitrary URLs are not accepted by the server. Frontend and admin assets are separate, dependency-free except WordPress media and admin jQuery dependency declaration. Frontend assets load only with the shortcode. All IDs are strings; numeric values are nullable.

## Data model (schema 1)

- `programmes`: id, name.
- `departments`: id, name, programme (foreign ID).
- `schemes`: id, name, year, archived, resources.
- `batches`: id, name, scheme, optional department.
- `subjects`: id, name, description (master identity).
- `offerings`: id, subject, scheme, departments[] (many-to-many sharing), semester, code, category, role, group, status, order, notes, source, resources[], custom{}, l,t,p,hours,credits,duration,ie,ee,cia,practical,marks,load.
- `fields`: id, name, type, optional scheme, visible.
- `semesterNotes`: id, scheme, optional department, semester, text, resources[], credits, marks.
- `presets`: id, name, settings object.
- `settings`: global frontend preferences and redirect controls.
- `revision`: integer for optimistic concurrency; `schema`: migration version.

`chub_data` is a non-autoloaded WordPress option. `chub_history` stores the last eight snapshots. Save compares the serialized old option to prevent lost updates and increments revision; history is best-effort, not an audit-grade transactional log. All saves validate references and sanitize values; public JSON uses HEX encoding. No public write endpoint. Public offering drafts are excluded; visibility controls are presentational and published records are publicly accessible. Do not use this system for confidential academic or student data. Use `chub_public_data` filter to extend public output. Keep the shortcode and REST route stable. Existing data is retained after deactivation or deletion by design (manual cleanup only after backup).

## Scaling / extension

Current workspace limits: 6 MB serialized request payload, 10,000 items per collection, eight history snapshots; actual host POST/DB limits may be lower. For much larger deployments, migrate to indexed relational custom tables with explicit schema migrations, pagination and transactional version history. The small browser-side XLSX adapter handles the flat template, validates archive size and reads the first worksheet; avoid extending it into a general-purpose spreadsheet engine without a reviewed library. Any new admin write must enforce capability, nonce and server validation. Treat source HTML/CSV/JSON as untrusted. Do not automatically publish imports or infer academic rules.
Version 1.1.0 adds wp_ajax_chub_review. It checks the private page, administrator capability, read access and a page-specific nonce. The public REST handler never enables draft review. No database migration is needed.

Version 1.1.1 matches exact titles first during CSV and Excel import. LDRP documents open in a separate tab for native PDF viewing. Other hosts retain the embedded preview and direct link.

## Compact tables in 1.1.2

Design Studio → Column visibility → Details column (table only) restores the optional View control. The default is off, including for older presets. Exam duration and visible custom fields move under the title. Cards still expand. The student view and private preview omit the imported verification prompts, induction paragraph and specific NEP paper-format URL. The original notes and document remain in the administrator workspace. No database migration is required.

Version 1.2.0 loads assets/columns.js before the administrator or public renderer. Device settings are optional boolean keys prefixed desktop_ and mobile_. The server accepts the listed fields only. Each missing key falls back to the original display setting. The matchMedia query uses the same 850px boundary as automatic card layout. The export and preset formats retain these choices in settings. No rewrite of old data is required.

## Request lifecycle in 1.2.1

Activation uses add_option for an empty schema. The admin screen receives localized state, media controls and a history index. Form edits stay in memory until save. A successful write reloads the screen. Restore writes through the same compare-and-update function. The shortcode serializes a public projection into a JSON script element. public.js normalizes URL selections and builds the interface in the browser. review.js provides layout checks while public.js requests review data only when authorized review configuration exists.

The optional redirect handler runs at template_redirect priority 1. It matches site-relative legacy paths for GET and HEAD, skips previews and admin requests, checks for a published page outside the source set and calls wp_safe_redirect with 301. Ranges use semesters, single selections use semester. Redirects are disabled by default. No cron, server PDF proxy, schema rewrite or external runtime package is required.
