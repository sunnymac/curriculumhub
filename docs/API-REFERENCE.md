# Integration reference

## Public reads

GET /wp-json/curriculumhub/v1/curriculum returns a schema 1 object containing public registries, offerings, semesterNotes, fields and display settings. No authentication, server pagination or write verbs. Use the WordPress REST base for installations with different permalink settings. The shortcode and REST use the chub_public_data filter. Treat filters added by other plugins as trusted code.

Published offerings lose their status property. Referenced master records, relevant notes and scheme resources can be public. Presets, revision, redirect settings, draft-only references and non-visible custom definitions are excluded. Archive display, device settings and query filters do not restrict access to this payload.

## Shortcode and links

`[curriculumhub programme="demo" department="studio" scheme="sample" semester="3" layout="list"]`

All attributes are optional. Use stored IDs for programme, department, scheme and preset. Layout accepts auto, table, list or grid. A preset supplies display settings and a valid explicit layout overrides its layout. URL selections use programme, department, scheme, batch and semester. For example `?scheme=sample&semester=3`. The legacy range parameter semesters supports 1-2, 3-4 and 5-8. Use one semester selector at a time.

## Internal WordPress AJAX

POST to the localized admin-ajax.php address using the signed-in session. WordPress checks manage_options and a nonce. These handlers are internal UI contracts. Never distribute a nonce or place it in public HTML caches.

| action | task and fields | Effect |
|---|---|---|
| chub_admin | save, revision, data (JSON, ≤6000000 bytes) | Validate and persist |
| chub_admin | restore, revision, index | Restore the indexed snapshot as a new revision |
| chub_admin | migrate, source, optional html (≤3000000 bytes) | Parse an allowlisted source for review |
| chub_review | page, page-specific nonce | Return drafts only after private slug, status and read capability checks |

Admin nonce action is chub_admin. Review uses chub_review_ followed by the page ID. Success responses use WordPress success/data. Validation and conflicts can return 400. Permission and nonce failures can return 403. Reload before retrying a conflict.
