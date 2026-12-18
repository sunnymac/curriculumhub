![CurriculumHub banner](docs/brand/readme.png)

# CurriculumHub

<img src="docs/brand/logo.png" width="64" alt="CurriculumHub open book logo" align="right">

**One Curriculum. One Platform. Endless Possibilities.**

An open-source academic curriculum management plugin for WordPress. Maintain one subject catalogue across departments while keeping each cohort's codes, assessment scheme and documents together.

![Latest release](https://img.shields.io/github/v/release/sunnymac/curriculumhub?include_prereleases)
[![GPL-2.0-or-later](https://img.shields.io/badge/license-GPL--2.0--or--later-125791)](LICENSE)
![Stars](https://img.shields.io/github/stars/sunnymac/curriculumhub)
![Forks](https://img.shields.io/github/forks/sunnymac/curriculumhub)
![Open issues](https://img.shields.io/github/issues/sunnymac/curriculumhub)
![Release downloads](https://img.shields.io/github/downloads/sunnymac/curriculumhub/total)
![Last commit](https://img.shields.io/github/last-commit/sunnymac/curriculumhub)

[Install](#installation) · [Quick start](#quick-start) · [Shortcode](#shortcode) · [Screenshots](#screenshots) · [Documentation](#documentation) · [Release notes](RELEASE-NOTES-v1.2.1.md)

## About

A shared course can have one title, several department combinations and different marks in different years. Editing separate syllabus pages makes those differences hard to track. CurriculumHub stores the title once and attaches scheme-specific information to each offering. The catalogue runs on your WordPress site without a hosted CurriculumHub service.

| Students | Administrators |
|---|---|
| Filter by programme, department, scheme, mapped batch and semester | Maintain programmes, cohorts, subjects and shared offerings |
| Search by title or code across curricula | Prepare drafts, clone semesters and manage elective slots |
| Switch between table, list and grid | Configure desktop and mobile fields separately |
| Open resources, share a selection and print | Import Excel or CSV, export JSON and restore saved revisions |

## Screenshots

![Student filters and compact table](docs/screenshots/public-desktop.jpg)

| Mobile cards | Administrator dashboard |
|---|---|
| <img src="docs/screenshots/mobilecards.jpg" width="205" alt="Mobile course cards"> | ![Dashboard counts](docs/screenshots/ch-dashboard.jpg) |

![Expanded subject with PDF preview link](docs/screenshots/course-details.jpg)

[Subject registry](docs/screenshots/subjects.jpg) · [Semester Builder](docs/screenshots/builder.jpg) · [Import and export](docs/screenshots/ch-import.jpg) · [Design Studio](docs/screenshots/CurriculumHub-Column-Settings.jpg) · [Reports](docs/screenshots/reports.jpg)

## Installation

Declared requirements are WordPress 6.2+, PHP 7.4+ and modern JavaScript. Prefer maintained versions. PHP DOM is required for optional legacy HTML import. Elementor is optional.

1. Get **CurriculumHub-v1.2.1-WordPress.zip** from the release assets and verify its SHA-256. GitHub's generated source archive is intended for developers.
2. Open **Plugins → Add New Plugin → Upload Plugin**, select the installation ZIP, install and activate.
3. Open **CurriculumHub** with an administrator account. New installations start empty.

## Quick start

1. Create a programme, department, academic scheme and master subject. Map batches only when you know the correct admission rules.
2. Add a draft offering in **Semester Builder**. Choose a semester and departments. Enter the code, hours, marks and syllabus URL. Apply the form and **Save workspace**.
3. Verify the row, choose **Publish selected** and save again. Add the shortcode to a page and check it signed out.

For a disposable sandbox, [six synthetic drafts](examples/demo.json) are available. Importing JSON replaces the workspace when saved.

## Shortcode

```text
[curriculumhub]
[curriculumhub programme="demo" department="studio" scheme="sample" semester="3" layout="list"]
```

| Attribute | Value |
|---|---|
| programme, department, scheme | Registry IDs used as initial selections |
| semester | 1 through 20 |
| layout | auto, table, list or grid |
| preset | Saved Design Studio preset ID |

Filters set an initial view. Published information remains publicly accessible.

## Managing a curriculum

- **Configuration and revisions.** Reuse a master title for shared subjects. Clone selected offerings into a new scheme as drafts to preserve historical codes and marks.
- **Resources.** Use Media Library or external URLs for syllabi, lab manuals, papers and other resources. Some PDFs open in a new tab.
- **Import and export.** Use the first worksheet of the Excel template or UTF-8 CSV. Check skipped duplicates. Export JSON for full workspace recovery. History retains up to eight previous snapshots.
- **Design.** Save colours, typography, density and layout presets. Each device has 17 switches. Mobile rules apply through 850 CSS pixels. Subject titles stay visible.
- **Maintenance.** Keep a site backup including PDFs. Check status and signed-out results after each update.

## Documentation

| For | Guides |
|---|---|
| Students and staff | [User guide](docs/USER-GUIDE.md) · [Administrator guide](docs/ADMIN-GUIDE.md) · [Customization](docs/CUSTOMIZATION.md) |
| Site owners | [Installation](docs/INSTALLATION.md) · [Migration](docs/MIGRATION-GUIDE.md) · [Recovery](docs/BACKUP-RESTORE.md) · [Troubleshooting](docs/TROUBLESHOOTING.md) |
| Developers | [Architecture](docs/ARCHITECTURE.md) · [Storage](docs/DATABASE-SCHEMA.md) · [API](docs/API-REFERENCE.md) · [Development](docs/DEVELOPER-GUIDE.md) · [AI handover](AGENTS.md) |
| Maintainers | [Tests](docs/TEST-REPORT.md) · [Deployment](docs/DEPLOYMENT.md) · [Changelog](CHANGELOG.md) · [Roadmap](ROADMAP.md) |

## Compatibility and limitations

The 1.2.1 upgrade was exercised on WordPress 6.6.2 with PHP 7.4.33 and Elementor. JavaScript fixtures passed. Clean installation, independent restore, PHP matrix and broader browser tests remain pending. See the [test report](docs/TEST-REPORT.md).

The editor saves a whole workspace, capped at 6 MB per save. Excel interchange is a flat template. Official totals require human review. External document hosts control access. The optional legacy adapter is site-specific and disabled by default. Use the screenshots above as a walkthrough.

## FAQ

**Do I need a page builder?** A WordPress Shortcode block works independently.

**Can I hide individual columns on phones?** Yes. Use Design Studio → Column visibility. Display settings cannot protect confidential information.

**Will editing a subject change old semesters?** Changing its master title affects linked offerings. Create a separate master if the old title must stay intact.

## Community and citation

Read [Contributing](CONTRIBUTING.md) and the [code of conduct](CODE_OF_CONDUCT.md). Use Issues for reproducible bugs and feature requests. Follow [Security](SECURITY.md) privately for vulnerabilities.

Distributed under [GPL-2.0-or-later](LICENSE). Cite the software using [CITATION.cff](CITATION.cff). For example, Makwana, S. (2026). *CurriculumHub* (v1.2.1) [WordPress plugin].

Developed and maintained by [Sanjay Makwana](https://github.com/sunnymac). If CurriculumHub helps your department, please star the repository.
