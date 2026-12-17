# CurriculumHub

**One syllabus page. Multiple programmes, departments, curricula and semesters.**

CurriculumHub is a standalone, open-source WordPress plugin created for flexible institutional curriculum management. Developed by [Sanjay Makwana](https://github.com/sunnymac). It is designed to work with WordPress themes, Gutenberg Shortcode blocks and Elementor's Shortcode widget without editing theme files.

## Features

- Programme, department, curriculum version and admission-batch registry; shared master subjects and department-linked offerings.
- Semester builder with teaching hours, credits, assessment components, elective slots/options, conditional courses, manual official totals, publication status, notes and custom fields.
- Responsive public interface: automatic desktop table/mobile accordion, list and grid, subject search, global search, semester filters, shareable URLs and print-to-PDF via browser.
- Resource links and embedded document preview with fallback, WordPress Media Library picker, optional virtual labs, paper formats and other links.
- Design presets, global visibility switches, colour, spacing density, radius and text size.
- Draft import from XLSX and CSV and full JSON backup/restore, revision snapshots, reports and a VSITR-specific legacy HTML migration assistant.
- REST read endpoint, optional legacy redirects and developer documentation.

## Requirements

WordPress 6.2+, PHP 7.4+ (8.2+ recommended), a modern browser with JavaScript. PHP DOM is required for legacy HTML migration; manual entry and CSV/JSON do not require it. No paid dependencies or external JavaScript CDNs. The package has not been installed on a live WordPress instance in this delivery; use staging first.

## Install

1. Download the WordPress release ZIP (not a ZIP containing an extra source folder).
2. WordPress → Plugins → Add New → Upload Plugin → Choose ZIP → Install Now → Activate.
3. Open **CurriculumHub** in the administrator menu. Create your programme, department and curriculum records. For VSITR, use the starter setup button and the migration tab.
4. Create a test page with a Shortcode block or Elementor Shortcode widget. Paste `[curriculumhub]`. Use a full-width layout and disable the theme page title/banner if available.
5. Add subjects and semester offerings; mark reviewed offerings as published; click **Save workspace**. Clear page caches and test the page.

```text
[curriculumhub]
[curriculumhub department="ce" scheme="nep" semester="3"]
[curriculumhub layout="list"]
[curriculumhub preset="YOUR_PRESET_ID"]
```

Shortcode defaults can be changed by URL filters. These are starting selections, not access restrictions. Example: `/syllabus/?department=ce&scheme=nep&semester=3`.

## Documentation

- [Administrator guide](docs/ADMIN-GUIDE.md)
- [VSITR migration and verification](docs/VSITR-MIGRATION.md)
- [Architecture and data model](docs/ARCHITECTURE.md)
- [GitHub and release workflow](docs/GITHUB.md)
- [Developer/AI handover](AGENTS.md)
- [Changelog](CHANGELOG.md)

## Current boundaries

The first release uses one non-autoloaded WordPress option for the curriculum workspace and eight history snapshots; it is suited to modest institutional datasets, not an unlimited-scale SIS. XLSX supports a flat first-worksheet template, not arbitrary university workbooks, merged layouts or formula evaluation; CSV is the fallback. Elementor/Gutenberg use standard shortcode integration, not a dedicated widget/block. Print-to-PDF is browser-based, not server PDF generation. Design presets apply through shortcode; no granular department-level permission or visibility override engine, automated link checker, curriculum comparison UI, or institution-wide faculty integration is included. No background migration or automatic publishing is performed. Imported HTML must be verified; first-year branch and elective allocations are not inferred as official.

## Contributing and license

Issues and pull requests are welcome. Use anonymized fixtures and never commit WordPress credentials, backups with private data, or unpublished documents. Please star the project if it helps your institution. GPL-2.0-or-later; see [LICENSE](LICENSE). University syllabus files remain subject to their original owners' rights and are linked, not redistributed.
