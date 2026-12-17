# Release candidate verification

Executed locally: PHP syntax lint (all plugin PHP files); JavaScript syntax checks; lightweight model validation tests (six rows, 22 credits, 780 marks, draft preservation, invalid subject rejection); Chromium browser fixture (desktop table, search, details, 375px and 320px mobile width, basic admin editing and design controls); XLSX read of an openpyxl-generated compressed workbook and export opened with openpyxl.

Not executed: real WordPress activation, AJAX/database writes, nonce/capability integration, actual Elementor/Hello theme, LiteSpeed cache integration, external PDF framing, or seven-page live migration. PHP DOM is absent in the local CLI; DOM parser fixture is skipped locally and enabled in GitHub Actions. A real WordPress staging instance is required for the final release gate. Do not interpret browser fixture tests as full integration tests.
