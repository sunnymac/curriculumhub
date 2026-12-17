# VSITR migration

Use a staging/test page before replacing the production syllabus. The plugin does not change the existing site or menu when activated.

1. Export a full WordPress backup and keep all seven old pages published.
2. CurriculumHub → Dashboard → Create VSITR programme/departments/schemes → Save workspace.
3. Open VSITR Migration, choose a source and Fetch and preview. The server fetches the fixed official URL (or provide a saved HTML file if loopback/remote fetch fails). The parser uses DOM table cells, including row/column spans, and captures the subject anchor URL. It is heuristic, not a certified migration. Repeat for each source and Apply draft records; Save workspace.
4. Compare every draft with the original table. Verify code/title, links, numeric columns, semester allocations, elective slots/options and totals. Use Semester Notes for official totals, notes and paper format links. The parser does not import every table heading/total/resource automatically.
5. Create explicit batch mappings only after university confirmation. The starter CBCS scheme groups the legacy 2017–18 and 2018–19 pages; split into separate scheme versions if your university's batch mapping requires it. Do not publish the first-year CBCS records until its branch mismatch is resolved.
6. Publish reviewed records and check the test page while logged out. Test every department/scheme/semester, PDFs, search, credits, phone widths 320/375/768 and desktop. Check that draft subjects are invisible.
7. Once approved, edit `/syllabus/` using Elementor or WordPress; remove old table/banner content, insert `[curriculumhub]`, retain the existing header/footer and update. Remove the seven submenu items from the active WordPress menu; retain a single Syllabus link.
8. Optionally set Design Studio → Target WordPress page ID to the new syllabus page, enable legacy redirects, Apply settings and Save workspace. The redirect is temporary (302), maps each of seven exact page slugs to a default filtered selection and can be disabled immediately. Do not enable until all old data is accessible; original page links may redirect, but individual PDFs are unaffected. Purge LiteSpeed cache after changes. Never delete legacy pages prematurely.

## Sources

| Source | Mapping |
|---|---|
| https://vsitr.ac.in/first-year-nep-effect-academic-year-2025-26/ | NEP first year, shared semester choices |
| https://vsitr.ac.in/be-second-year-nep/ | NEP semester 3 (no semester 4 assumed) |
| https://vsitr.ac.in/ce-cse-it-first-year-syllabus/ | CBCS first year; heading says Mech/Auto/Civil/Elect, verify branch |
| https://vsitr.ac.in/ce-cse-it-second-year-syllabus/ | CBCS semesters 3–4 |
| https://vsitr.ac.in/ce_semester-5-to-8/ | CBCS CE semesters 5–8 |
| https://vsitr.ac.in/cse-semester-5-to-8/ | CBCS CSE semesters 5–8 |
| https://vsitr.ac.in/it-sem-5-to-8/ | CBCS IT semesters 5–8 |

## Offline starter

`examples/vsitr-nep-sem3-draft.json` contains the six Semester 3 rows transcribed from the visible NEP scheme (22 credits, 780 marks). It is an optional **full replacement backup**, not an additive import; use only in a clean workspace. The records are drafts and contain source-page links, not direct PDF links. The migration assistant is preferred for obtaining the original document links. No complete offline seven-page dataset is bundled. The build environment could not fetch raw live HTML; the server migration remains to be tested on staging.
