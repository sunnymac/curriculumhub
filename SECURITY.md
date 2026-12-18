# Security and privacy

Report vulnerabilities privately to [Sanjay Makwana](https://github.com/sunnymac) via GitHub private vulnerability reporting when enabled. If unavailable, ask for a private channel in an issue without disclosing details. Provide the version, impact, minimal synthetic reproduction and proposed mitigation. Never send production credentials or database copies. Prioritize the current release line.

## Review of 1.2.1

- Admin menu and writes require manage_options. AJAX checks a nonce. Review checks private page status, exact slug, page read capability and page-bound nonce. There is no anonymous write route.
- The model checks IDs and relationships, bounds numbers and accepts HTTP(S) resource URLs. WordPress sanitization, prepared conditional updates, hex-encoded JSON and JS escaping are used. Review every new HTML interpolation and URL context separately.
- Public REST and shortcode projections exclude draft offerings. Linked descriptions, resources, notes, archived published rows and visually hidden values can remain public. Do not store personal or confidential data. Keep review pages outside shared caches.
- Fixed-source migration uses a safe WordPress HTTP request with limits. Administrators should use trusted spreadsheets and backups. JSON can replace published state and redirect preferences. Inspect imported settings before saving. External link hosts can receive visitor requests.
- The public tree contains synthetic examples, cropped UI captures and the optional adapter's public paths. No production export, PDF content, institutional logo, account bar, secret file or prior Git history is included. Review any existing remote history separately before combining trees.

This is a manual code and package review. It does not certify security. Recheck capabilities, nonce rejection, import handling, cache isolation and output encoding on staging before wider deployment.

## Portability review

The optional adapter contains fixed public legacy paths. With redirects off it does not redirect visitors. The view layer also strips specific imported note phrases and one legacy PDF URL from matching records without changing the stored originals. Check these exact matches before adopting the same text or scheme identifiers elsewhere. Consider moving this cleanup behind an adapter setting in a future version.
