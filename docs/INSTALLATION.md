# Installation

Use a staging site with WordPress 6.2+ and PHP 7.4+ (declared floors). Prefer maintained releases. Use a modern browser with JavaScript and structuredClone. PHP DOM is needed for legacy table parsing. Compressed Excel files need browser support for deflate-raw decompression. CSV is the fallback.

1. Download CurriculumHub-v1.2.1-WordPress.zip and SHA256SUMS.txt. Compare the first digest using sha256sum or Get-FileHash with SHA256.
2. Under Plugins → Add New Plugin → Upload Plugin select the installation ZIP. Install and activate. The expected path is curriculumhub/curriculumhub.php.
3. Open CurriculumHub with manage_options. Expect empty lists on first activation. On an update verify existing counts and settings before editing.
4. Use the [administrator walkthrough](ADMIN-GUIDE.md) or import examples/demo.json on disposable staging only. JSON replacement can overwrite all prior work.
5. Add [curriculumhub] to a Shortcode block or Elementor Shortcode widget. Use a full-width page. Verify one published row signed out and one draft visible only in authorized review.

For upgrades follow [deployment](DEPLOYMENT.md). Deactivation leaves both options in the database. There is no uninstall cleanup routine.
