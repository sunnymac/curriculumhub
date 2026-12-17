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
