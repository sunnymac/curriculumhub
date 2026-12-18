# Changelog

## 1.2.1 — Legacy navigation
- Opt-in permanent redirects match seven exact legacy paths independently of page publication status.
- Grouped semester URLs preserve both first-year semesters, both CBCS second-year semesters and all four upper semesters. Individual semester buttons remain available.
- Suppress links back to redirected source pages. New installations start without a seeded programme. Existing workspaces are retained.

## 1.2.0 — Independent desktop and mobile visibility
- Added a two-column field selector to Design Studio with 17 options per device.
- Applied field selections to subject rows, cards, details, links and summary values on viewport changes.
- Preserved older settings and presets as defaults. Existing data requires no migration.
- Added server-side boolean validation and tests for both screen sizes.

## 1.1.2 — Compact tables
- Hide the redundant Details column by default. Design Studio can restore it.
- Keep exam duration, effective year, other visible custom fields and notes in the subject cell. Preserve expandable cards and syllabus links.
- Omit the administrator subtitle, imported review instructions and first-year NEP paper-format link from display. Source data stays in the workspace.
- Keep numeric cells and words in column labels intact.

## 1.1.1 — Import and document fixes
- Match exact titles before case-insensitive fallback to avoid three duplicates on a VSITR round trip.
- Use the browser PDF viewer in a new tab for LDRP links blocked inside the sandbox. Use a Drive preview URL while retaining the original link.
- Retain all option keys and data. No activation migration required.

## 1.1.0 — Private curriculum review
- Added a restricted AJAX review on the private curriculum-preview page and an embedded viewport check. Draft data stays out of shortcode HTML and REST responses.
- Filtered draft-only registry entries, notes, hidden custom fields and redirect configuration out of public data.
- Added back and forward navigation, limited semester and batch choices to available records, tightened small-screen spacing and fixed the unsaved indicator.
- Included 2021–22 in VSITR setup. Existing workspaces and schema remain unchanged.

## 1.0.0 — Initial release candidate
- Central data model, shared subjects, batch mappings, semester offerings, draft/publish, notes, custom fields and resources.
- Responsive shortcode, public read endpoint, filters, search, expandable cards and table, preview links, share and print controls.
- Admin workspace, design presets, XLSX, CSV and JSON import/export, history, cloning selected semester records, reports and fixed-source VSITR migration assistant.
- Documentation, optional six-record VSITR draft starter, basic model tests and GitHub Actions checks.
- Staging integration and all imported curriculum rows require verification before production use.
