# CurriculumHub v1.2.1 — First Public Release

**Proposed pre-release · GPL-2.0-or-later**

Manage a shared course catalogue from WordPress. A single shortcode lets students choose their curriculum, search by subject or code, follow document links and print a semester view.

## Highlights

- Reuse subject titles across departments and keep codes, teaching hours, marks and resources specific to each offering.
- Create draft offerings, clone semesters, review totals, import spreadsheets and export JSON. Keep up to eight previous workspace snapshots.
- Configure 17 visibility settings independently for desktop and mobile. The compact table hides Details by default. Expandable cards remain available.
- Version 1.2.1 starts fresh workspaces empty, adds grouped semester links and supports seven optional permanent legacy redirects without linking back to redirected sources.
- Earlier fixes improve duplicate title matching, browser history, document viewing on hosts that block embedding and imported note cleanup.
- Private review requires administrator capability, private-page access and nonce validation. Guest output excludes draft-only data and redirect configuration.

## Install or upgrade

Use **CurriculumHub-v1.2.1-WordPress.zip**. Verify its SHA-256, then upload under Plugins → Add New Plugin and activate. Configure the registries and publish reviewed offerings. Add [curriculumhub] to a page.

For upgrades export JSON and back up WordPress first. Test replacement on staging. Schema 1 stays in place. Verify counts and device settings after replacement, then clear the relevant page cache.

## Compatibility and limitations

Declared minimum WordPress 6.2 and PHP 7.4. Observed upgrade on WordPress 6.6.2 with PHP 7.4.33 and Elementor. Modern JavaScript required. PDF behaviour depends on the host. Imports use a flat worksheet. Device visibility is presentational. Review published data carefully. Isolated install, full PHP matrix, restore and broad browser checks remain pending.

Developed and maintained by [Sanjay Makwana](https://github.com/sunnymac).
