# Contributor environment

Use an isolated WordPress site with debug logging restricted to developers. Copy the runtime directory from the generated ZIP to wp-content/plugins. Use PHP CLI with DOM, Node 22 and Python 3.9+ for checks. No npm or Composer build is necessary.

```sh
set -e
find . -name '*.php' -print0 | xargs -0 -n1 php -l
php tests/model-test.php
php tests/redirect-test.php
for f in assets/*.js tests/*.js; do node --check "$f"; done
for f in tests/*.js; do node "$f"; done
python3 scripts/build.py v1.2.1
```

The model test uses stub WordPress functions. The redirect test exercises path selection, not HTTP. JS fixtures extract renderer functions by name. Adjust fixture boundaries when refactoring. The synthetic demo has six draft offerings, 22 credits and 780 marks. Use it only on disposable staging.

1. Test fresh activation, repeated activation and an upgrade from a previous workspace. Verify IDs, nullable zeros, visibility and revision history. Compare JSON before editing.
2. Publish one row and leave five drafts. Inspect shortcode output and REST in a guest session. Verify review with a private page, a permitted administrator and a lower-capability account. Expired nonces must fail.
3. Check concurrent saves in two tabs. Restore on staging and confirm the new revision. Exercise CSV and compressed Excel interchange, duplicate titles, invalid mappings and formula-looking values.
4. Test empty/archived schemes, shared rows, slots and options, conditional totals and exact legacy matches. Check back/forward, copy, print, keyboard and layouts at both sides of 850px.
5. Compare the generated ZIP with the runtime tree and reinstall it before tagging. Review display escaping, translation and WordPress coding conventions on each change. PHPCS is not configured in this project.
