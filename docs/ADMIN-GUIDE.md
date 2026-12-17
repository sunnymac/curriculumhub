# Administrator guide

## Everyday workflow

The admin area is a workspace. An individual form's **Apply to draft workspace** updates browser state only; click **Save workspace** to persist. Only offerings marked Published become visible. Download a JSON backup before large edits. Concurrent saves are rejected; reload and reapply changes when necessary.

1. Programmes: add degree names.
2. Departments: attach each department to a programme.
3. Schemes: create regulation versions with distinct IDs, effective years, and optional shared resources. Archive old versions only if you intend to hide them when Show archived is off.
4. Batches: map named admission cohorts to a scheme, optionally restricted to a department. Do not assume a batch mapping from the year alone.
5. Subjects: maintain the canonical course title. Editing the title affects every linked offering. If a historical title must remain unchanged, create another master subject.
6. Semester Builder: select a master subject, scheme, applicable departments, semester, subject code, category, course role, teaching and examination data. Blank means unknown; zero means explicitly zero. Use Calculate hours and marks if every constituent value is known. Official values may override calculations.
7. Semester Notes: attach a semester note, paper format or official totals per department or for all departments on a scheme. For conditional courses use official totals after verification.
8. Custom Fields: add text/number field definitions and set visibility. Fill them when editing offerings. Scheme-specific fields appear only on matching public records.

## Updates, copies and electives

For a minor correction, edit the existing offering. For a regulation change, add a new scheme and duplicate/clone selected semester offerings to that scheme as drafts. Set new codes, marks, links and batch associations. Publish only after approval. Do not overwrite a syllabus applicable to past students. For a shared subject with divergent departmental values, duplicate the offering and remove that department from the original. Elective slots carry official credits/marks and count once; options link individual alternatives and are excluded from totals. Conditional records (including shared first-year semester choices) cause computed totals to be suppressed unless official totals are entered. This is not an individual elective-selection engine.

## Documents

Resources are entered one per line `type | label | https://...`. Types: syllabus, paper, lab, manual, exam, other. Media Library picker appends a syllabus line; change the type or label if needed. External servers may block framing; use the open-in-new-tab fallback. Download depends on the document host. Only link files permitted for public access. Hiding a field is a visual preference, not a security control; published data is accessible through the public endpoint.

## Display

Design Studio controls colours, compact/normal density, radius, font size, field visibility, archive visibility, heading, and layout. Apply settings then Save workspace. Save named presets and use their generated shortcode to apply alternate designs. The default automatic layout switches to cards below 850px; explicit Table view may scroll within the table only. Theme headers and page titles are outside plugin control. Use the existing Elementor header/footer and a full-width page without the theme title/banner. Print / PDF uses the browser print dialog; theme print rules may vary.

## Bulk import and backup

Export the XLSX or CSV template. Use Excel to edit the first worksheet, or save UTF-8 CSV. XLSX import uses cached values and does not evaluate formulas; do not change the header row. All fields are exported as text. `scheme` and `departments` use exact IDs; separate department IDs with semicolons. Rows import as drafts, matching title reuses a master subject, exact title/code/scheme/semester/department set duplicates are skipped. Invalid mappings are skipped. Review the preview and the count of skipped rows. CSV carries basic offering fields and two resource links; JSON preserves custom fields, all resources, presets and configuration. JSON restore replaces the workspace after confirmation and Save workspace. Use the History tab to restore one of eight previous snapshots. Store exports securely.

## Publishing checklist

Verify department, batch, scheme, code, semester, teaching/exam totals and syllabus links against official sources. Select reviewed offerings in Semester Builder and click Publish selected. Save workspace. Clear LiteSpeed cache and any CDN cache, then test as a logged-out user on desktop and mobile. Avoid sharing draft URLs or deleting legacy pages until migration is approved.
