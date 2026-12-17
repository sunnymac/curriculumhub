# GitHub setup for Sanjay Makwana

Suggested repository: `sunnymac/curriculumhub` (create it if available). Description: Open-source WordPress plugin for academic curriculum and syllabus management. Topics: wordpress-plugin, syllabus, curriculum-management, education, elementor, php.

1. Sign in to GitHub; New repository → `curriculumhub` → Public (or Private until reviewed). Do not initialize README/license if using Git CLI below.
2. Extract the GitHub source ZIP into an empty local folder. The root must contain `curriculumhub.php`, `README.md`, `LICENSE`, `includes`, `assets`, `docs`, `tests`, `.github` and `AGENTS.md`.
3. Upload via GitHub web Add file → Upload files (include hidden `.github` and `.gitignore`, if browser upload omits them use Git), or run:

```sh
git init
git add .
git commit -m "Initial CurriculumHub release"
git branch -M main
git remote add origin https://github.com/sunnymac/curriculumhub.git
git push -u origin main
```

4. Open Actions and check lint/model tests. In Releases → Draft a new release, create tag `v1.0.0`, choose `main`, title `CurriculumHub 1.0.0`, paste the changelog and attach the **WordPress installation ZIP** as release asset. Publish after staging validation. The automatically generated GitHub Source code ZIP is not the supported WordPress install package.
5. For changes, update version in plugin header and CHUB_VERSION, update changelog and tests, commit, and package a ZIP with one root folder `curriculumhub/`. Attach it to a new tagged release. WordPress plugin upload/replace should preserve data; take backup first. No automatic GitHub updater is included.

Never upload wp-config.php, credentials, database exports, access tokens, or institutional private records.
