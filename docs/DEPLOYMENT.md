# Shipping an update

## WordPress

Back up the site and export JSON. Rehearse replacement on staging and compare before/after workspace exports. Upload the installation ZIP via Plugins, review the version comparison and replace the existing plugin. Confirm activation, record counts and selected links. Purge affected page caches and inspect signed-out views. Use the [rollback procedure](BACKUP-RESTORE.md) if data changes unexpectedly.

## GitHub maintainer checklist

1. Branch from main. Update the header, CHUB_VERSION, readme stable tag, changelog, citation version and release date, package references, notes, screenshots and verification matrix. The citation date for 1.2.1 records first documented production use, not a GitHub release. Record GitHub publication separately.
2. Follow [local checks](DEVELOPER-GUIDE.md), review the diff, scan the full tree and history for data and secrets, then test the installation archive. Inspect the contents of dist. The build only writes the plugin ZIP and its digest.
3. Review and merge the pull request. With publication approval create an annotated tag on the reviewed main commit, for example `git tag -a v1.2.1 -m "CurriculumHub v1.2.1"` followed by `git push origin v1.2.1`. Never reuse a published tag.
4. The package workflow runs checks and uploads a workflow artifact. Extract that wrapper. Compare its plugin files against the tested build. ZIP metadata can differ. Publish the exact tested ZIP with its corresponding checksum. For 1.2.1 retain the original installed archive. Do not pair a rebuilt ZIP with the original digest.
5. In Releases create a draft from that tag, paste the release notes, select pre-release if testing is incomplete and attach only the installation ZIP and checksum. GitHub supplies source archives. The handover checksum also covers separately provided files. Use only the matching line when verifying a single file.
6. Verify the tag, linked assets, accessible images, issue templates and downloaded hash anonymously after publication. There is no automatic site deployment.
