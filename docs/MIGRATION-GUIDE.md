# Moving an existing curriculum

Keep an export and a URL inventory. Create target registries before preparing the first Excel sheet. Use exact IDs, separate department IDs with semicolons and keep the template headers. Start with two rows, including one shared subject. Compare imported drafts with source codes, roles, credits, marks and document destinations. Resolve skipped rows before the full import.

Matching prefers the exact title then falls back to case-insensitive matching. An existing combination of master, code, scheme, semester and department set is skipped. For revisions clone to a distinct scheme or edit existing rows. JSON is for whole-workspace replacement and can include published statuses. See [restore](BACKUP-RESTORE.md).

## Optional VSITR adapter

Only the named institution should enable its setup or seven fixed legacy paths. A manual fetch contacts the configured public site. Migrated pages may now redirect, so use saved original HTML when available. The parser requires DOM. Check every parsed row. This adapter also retains legacy presentation exceptions for particular import phrases, a first-year NEP paper link and PDF hosts.

The Design Studio switch and target page ID enable permanent same-site redirects. Test the destination shortcode before enabling them. First years use semesters 1–2, CBCS second year 3–4, NEP second year semester 3, and upper-year departments 5–8. These are fixed rules. Other sites should leave this switch off and use their own redirect manager. Cached permanent redirects may persist after rollback.
