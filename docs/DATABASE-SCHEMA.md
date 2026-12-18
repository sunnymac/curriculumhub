# Storage contract · schema 1

Each site uses two non-autoloaded entries in its WordPress options table. No custom tables or per-student records are needed. See [all fields](ARCHITECTURE.md).

| Collection | Relationship or constraint |
|---|---|
| programmes → departments | Each department requires one valid programme ID |
| schemes → batches | One scheme per batch, department optional |
| subjects → offerings | Each offering has a master, one scheme and at least one department |
| semesterNotes | Scheme and semester, optionally a department |
| fields → custom | Visible text or numeric definition, optionally scheme-specific. Values stored as strings by field ID |
| presets | Named settings snapshots |

chub_data stores the schema, revision, collections and settings. IDs are sanitized keys up to 80 bytes, unique per collection. Courses have semesters 1–20. Numbers become null for missing or invalid values, otherwise bounded from 0 through 100000. Each resource collection keeps at most 30 HTTP(S) links. Each list is sliced at 10000 entries. Validate counts before importing to avoid truncation.

chub_history contains up to eight newest-first entries with time, user ID and prior data. A prepared conditional update compares the previous serialized option and checks the submitted revision. The options cache is invalidated on success. Snapshot insertion happens separately. JSON exports contain current workspace data only. Do not edit serialized values directly.
