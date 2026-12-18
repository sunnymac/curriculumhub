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

Design Studio controls colours, compact/normal density, radius, font size, field visibility, archive visibility, heading, and layout. Apply settings then Save workspace. Save named presets and use their generated shortcode to apply alternate designs. The default automatic layout switches to cards at 850px and below; explicit Table view may scroll within the table only. Theme headers and page titles are outside plugin control. Use the existing Elementor header/footer and a full-width page without the theme title/banner. Print / PDF uses the browser print dialog; theme print rules may vary.

## Bulk import and backup

Export the XLSX or CSV template. Use Excel to edit the first worksheet, or save UTF-8 CSV. XLSX import uses cached values and does not evaluate formulas; do not change the header row. All fields are exported as text. `scheme` and `departments` use exact IDs; separate department IDs with semicolons. Spreadsheet rows import as drafts, matching title reuses a master subject, exact title/code/scheme/semester/department set duplicates are skipped. Invalid mappings are skipped. Review the preview and the count of skipped rows. CSV carries basic offering fields and two resource links; JSON preserves custom fields, all resources, presets and configuration. JSON restore replaces the workspace after confirmation and Save workspace. Use the History tab to restore one of eight previous snapshots. Store exports securely.

## Publishing checklist

Verify department, batch, scheme, code, semester, teaching/exam totals and syllabus links against official sources. Select reviewed offerings in Semester Builder and click Publish selected. Save workspace. Clear LiteSpeed cache and any CDN cache, then test as a logged-out user on desktop and mobile. Avoid sharing draft URLs or deleting legacy pages until migration is approved.

## Private review in 1.1.0

On a private WordPress page with the exact slug curriculum-preview, insert [curriculumhub]. Administrators with manage_options and read access see drafts through a separate authenticated request. Open Administrator layout check to inspect the same page at a fixed width. Other users see published data only. Keep the page private and exclude it from shared page caches. Notes for a published semester and resources on a published scheme are public. Verify these before publishing any offering. Remove review access by changing the page to draft.

Version 1.1.1 matches exact titles first during CSV and Excel import. LDRP documents open in a separate tab for native PDF viewing. Other hosts retain the embedded preview and direct link.

## Compact tables in 1.1.2

Design Studio → Column visibility → Details column (table only) restores the optional View control. The default is off, including for older presets. Exam duration and visible custom fields move under the title. Cards still expand. The student view and private preview omit the imported verification prompts, induction paragraph and specific NEP paper-format URL. The original notes and document remain in the administrator workspace. No database migration is required.

## Desktop and mobile columns in 1.2.0

Open **CurriculumHub → Design Studio → Column visibility**. Check each field under **Desktop** (above 850 CSS pixels) and **Mobile** (850 pixels or less). For example, uncheck Department load under Mobile to keep it only on larger screens. Choose **Apply settings**, then **Save workspace**. Reload the page and clear its page cache if needed. Verify the two layouts in the private preview.

The 17 choices cover code, category, lecture, tutorial, practical and total hours, credits, exam duration, internal and external marks, CIA, practical/viva, total marks, department load, custom fields, resources and the table Details button. Subject titles remain visible. The Details button is off by default. Mobile cards remain expandable. Hours and marks hidden in one layout also disappear from its expanded content. A hidden component suppresses the combined L-T-P summary. The credits and total marks switches also control the matching semester summaries. Settings follow viewport width, including when a visitor selects Table on a phone.

Existing settings and presets provide defaults until you apply a new selection. Save a preset after applying changes to retain both sets of choices. Visibility is a presentation setting. Keep unpublished or sensitive information out of published records.

## Walkthrough for a new administrator

Start with [installation](INSTALLATION.md). Leave the institution-specific setup button alone for manual configuration. Open the Dashboard to check your starting counts.

![Workspace summary](screenshots/ch-dashboard.jpg)

1. Under each registry choose **Add record**. Apply the form before moving on. Create a programme, its departments, a scheme and, when approved, a batch. Save and reload. Note the IDs shown under names for spreadsheet mappings.
2. In **Subjects** create one master per reusable title. Search before adding. An edit here can change old years too. For a code correction go to **Semester Builder**, edit the specific offering, update Code and apply. Save and search by the new code.
3. For a new semester create an offering with that semester number (1–20). Choose its departments, scheme and subject. Supply L, T and P, total hours, credits, exam duration, IE, EE, CIA, practical/viva, total marks and load where known. Use the official units consistently. Save a draft and compare with the approved scheme.
4. To offer a choice, create a slot and use the same elective group for its option rows. Check the slot total in Reports. For a revised programme, select only one source semester at a time, click **Clone selected to another semester / scheme**, then enter the destination semester and exact scheme ID. Repeat per semester. Review copied links, codes, groups, department lists and custom values. Add semester notes and cohort mappings separately.
5. To replace a PDF upload a versioned file in WordPress Media. In the offering editor remove the outdated resource line and add the new one with the picker or paste its public URL. Keep old files for previous cohorts. Save and test signed out. Scheme-wide links belong on Schemes, term-specific links on Semester Notes.
6. In **Import / Export**, start from **Excel template** or **Export Excel**. For revisions create the new scheme first. Map each row to its ID, preserve leading zeros as text, then upload the spreadsheet. Check the preview, choose **Apply draft records**, and inspect skipped rows. A matching row will not overwrite existing marks. Correct those in Semester Builder. Save, review and publish selected rows, then save again.
7. Check **Reports** against official totals and inspect the public filters. Export the accepted revision and store it privately. Follow [backup and restore](BACKUP-RESTORE.md) before upgrades.

![Subject registry](screenshots/subjects.jpg)

![Semester Builder](screenshots/builder.jpg)

![File tools](screenshots/ch-import.jpg)

![Column selections](screenshots/CurriculumHub-Column-Settings.jpg)

![Report rows](screenshots/reports.jpg)
