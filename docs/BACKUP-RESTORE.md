# Backup and recovery

Save pending edits. Reload and check the revision. Use Import / Export → Export JSON backup. Store a dated copy privately with the plugin version and record counts. Separately back up WordPress database, uploads, page templates, menus and plugin files. JSON records link URLs but contains neither PDF binaries nor previous snapshots.

**Recent mistake.** Export current data first. History → Restore writes the chosen snapshot immediately after confirmation and discards unsaved work. Check the revision, status counts and redirects. Up to eight prior snapshots are retained.

**JSON recovery.** Rehearse on a staging copy. Choose the trusted JSON file under Import / Export, check counts, apply the backup, confirm replacement and inspect publication status, URLs, settings and IDs before Save workspace. Recheck target page IDs on a different site. Clear caches and verify as a visitor.

**Broken plugin update.** Restore the last working plugin directory with the compatible database snapshot. Reconcile any intervening edits first. Re-enable the original navigation if reverting a site migration. A plugin downgrade alone will not restore pages or menus.
