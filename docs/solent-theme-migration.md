# Solent full theme migration — local implementation

Implemented locally on 2026-10-13. This document supersedes the first-slice report.
The eleven implementation phases have been carried through the application theme,
active shared layouts and feature styling. Browser coverage and functional limits
are recorded separately below; implementation completion does not imply every
role or data-writing workflow has been exercised.

No push, deployment, SSH session, live-server change or database migration was
performed for this work. Existing unrelated tenancy and dependency changes in the
checkout are outside this theme migration.

## Design and implementation architecture

Field CRM's CSS and Vue screens were used as visual and interaction references.
Solent continues to render Laravel Blade and use Bootstrap 4, jQuery, DataTables,
Bootstrap Select, its existing production-board handlers and operational routes.
Solent and tenant names, logos, currencies and navigation remain authoritative.

The theme uses neutral page surfaces, quieter borders and panels, a clear text
hierarchy, compact operational tables, consistent focus states and restrained
purple primary actions. Red, amber and green express semantic states. English
uses system typography; Arabic retains Cairo and RTL behavior. There is no page
zoom or transform scaling of the application.

### Shared ownership

| UI layer | Solent files that own it |
| --- | --- |
| Tokens, palette, typography, spacing and radii | `resources/css/solent/tokens.css` |
| Compile entry and asset versioning | `resources/css/solent/theme.css`, `webpack.mix.js`, `public/mix-manifest.json` |
| Main staff shell | `resources/views/layouts/app.blade.php`, `resources/css/solent/shell.css` |
| Sidebar and mobile drawer | `resources/views/layouts/navbars/leftsidebar.blade.php`, `shell.css`; existing sidebar event handlers retained |
| Topbar, search, profile and quick navigation | `layouts/app.blade.php`, `layouts/navbars/quicknav.blade.php`, `shell.css` |
| Header primitive | `resources/views/components/page-header.blade.php`, `components.css` |
| Buttons, forms, validation, cards, badges, alerts, tabs and Bootstrap modals | `resources/css/solent/components.css` |
| Plugin integration and retained specialized geometry | `resources/css/solent/plugins.css`; existing plugin JS and DOM |
| DataTables, table controls and pagination | `components.css`, `plugins.css`, owning feature module; existing DataTables initializers |
| Date-range picker | `resources/css/solent/range-picker.css`, `public/assets/js/datePicker.js`; versioned report script includes |
| Cases, production boards, deliveries and custom operational dialogs | `resources/css/solent/workflows.css`, existing module views and handlers |
| Clients, invoices, payments and statements | `resources/css/solent/finance.css`, existing financial views |
| Dashboard and reports | `resources/css/solent/reports.css`, `resources/views/dashboard.blade.php`, report views and shared `reports/partials/report-ui.blade.php` |
| Settings, users, permissions, catalogs and platform administration | `resources/css/solent/management.css`, existing management views |
| Staff login and password recovery | `resources/css/solent/auth.css`, `resources/views/auth/login.blade.php`, `auth/passwords/{email,reset}.blade.php` |
| Platform login | `resources/css/solent/platform-auth.css`, `resources/views/auth/platform-login.blade.php` |
| Client portal | `resources/views/layouts/portal.blade.php`, `app/Modules/Portal/Resources/views/portal/{login,dashboard}.blade.php`, `finance.css` |
| Monitor and older supported document layouts | `resources/views/layout/{mainlayout,mainlayout_blank,mainlayoutNoCSS}.blade.php`, scoped shell/feature CSS |
| Standalone maintenance, tenant and domain status pages | `resources/views/errors/*.blade.php`, `resources/css/solent/status.css` |
| Printing | `resources/views/layouts/print.blade.php`, `resources/css/solent/print.css`, scoped financial/report rules |

Paths in the table are repository-relative. The exact origin-to-owner catalog is
[`solent-theme-sources.json`](solent-theme-sources.json). Views with feature CSS
publish a readable `theme-scopes` value; shared layouts expose it through
`data-theme-screens`. This prevents generic legacy selectors from leaking into
other screens without changing IDs, plugin classes or JavaScript hooks.

### CRM reference mapping

Canonical reference root:
`C:\Users\Yazan\Desktop\Projects\GPTs\field-crm-standalone`.

| CRM reference | Adapted Solent target |
| --- | --- |
| `resources/css/app.css` | Token palette, hierarchy, component surfaces and focus states across the theme modules |
| `resources/js/Layouts/AppLayout.vue` | Existing Blade staff shell, sidebar, topbar and phone navigation |
| `Components/PageHeader.vue` | Blade page-header partial and consistent feature heading styles |
| `Components/FormSection.vue` | Existing grouped forms, card headers, field labels and validation in `components.css` and feature modules |
| `Components/CrmIcon.vue` | Existing Solent icon libraries with consistent size, color and action treatment; no CRM icon component imported |
| `Components/SearchInput.vue` | Existing topbar, DataTables and production search fields |
| `Components/Pagination.vue` | Existing DataTables/Laravel pagination DOM styled by shared rules |
| `Components/ReportFilters.vue` | Solent report filters and date picker; existing request parameters retained |
| `Components/ReportNavigation.vue` | Existing report navigation/active states and shared report partial |
| `Components/ReportEmpty.vue` | Existing report/table empty states and production search recovery |
| `Pages/Dashboard.vue` | Solent dashboard cards, hierarchy and neutral panels; original metrics and charts retained |
| `Pages/Events/CheckIn.vue` | Compact production rows, clear statuses and accessible action groups; no CRM check-in behavior imported |

## Screen inventory and reachability

The detailed source and installed-route inventories are in
[`solent-theme-screen-inventory.md`](solent-theme-screen-inventory.md).
Controller references and installed routes identify candidates, not proof of
reachability. The authenticated list below records actual HTTP 200 screens under
the supplied local administrator account.

| Functional area | Migrated screen families | Browser evidence / limit |
| --- | --- | --- |
| Dashboard and navigation | Main dashboard, welcome/inventory placeholder, shell, search and drawer | Authenticated; current dashboard values may be zero |
| Cases | List, new case, detail, edit, repeat, reject, modify, redo, rejected/deleted lists, monitor | Authenticated read-only rendering; creation and state changes were not submitted |
| Production | New and classic operations; design, milling, printing, sintering, pressing, finishing, QC and delivery boards | Authenticated render; detail panels and search exercised; assignments/transitions not submitted |
| Deliveries | Schedule, vouchers; collection/receive-payment screens inherit the shared financial/workflow system | Schedule/voucher authenticated; populated DataTables interactions exercised; driver-only collection flow not authenticated |
| Clients | List, create/edit, statement, print statement and payment document | Authenticated; no opening-balance or client edits submitted |
| Finance | Invoices, invoice document, new invoice, payments, collector payments, receivable payments | Authenticated; no financial writes or reconciliation performed |
| Reports | Units, jobs, QC, remakes, materials, implants; additional intel/driver reports share the report module | Six reports authenticated; picker interactions exercised; alternate-role report data not validated |
| Users and catalogs | User list/create/edit and permission form; materials, job types, tags, implants, failure causes and their forms | Main lists/create forms and user edit authenticated; catalog edits inherit shared form styling |
| Settings | System configuration, mobile-access statistics | Authenticated; settings were not changed |
| Authentication | Staff/platform login, password recovery/reset; existing confirmation/verification templates inherit the shared layout | Staff login authenticated; guest recovery/reset and platform login rendered as fixtures; no email/reset submission |
| Client portal | Login and dashboard | Presentation fixtures only; client guard/permissions not proven |
| Platform administration | Tenant list/create/detail/logo and database overview | Presentation fixtures only; platform guard/provisioning not proven |
| Status/recovery | Maintenance, domain selection, tenant status, demo unavailable and generic error | Shared theme; four representative status fixtures verified |
| Remaining installed families | Abutments, devices, contracts, labs, support, media and older utilities | Shared theme inherited; installed route/source inventory records them; data/role-specific flows not all browser exercised |

### Legacy and unavailable screens

- `resources/views/layouts/navbars/navs/auth.blade.php` is the older authenticated
  navbar. The current authenticated shell renders its own topbar/sidebar. This
  old branch has no observed active caller and was not promoted into the new UI.
- Archive, `oldLayout`, bundled demo/template assets and the `n` template folder
  are excluded from active migration. Unreferenced templates remain candidates
  for later deletion, not assumed live screens.
- `/profile` returns 404 and has no installed route in the current route snapshot.
  The profile template was not represented as a reachable screen.
- User ID 2 was unavailable; the verified edit screen used existing user ID 53.
- Case 15577 has no invoice and correctly redirects from its invoice URL. The
  standalone invoice check used existing invoice 16179.
- A new-case HTTP test using isolated SQLite is incompatible with the current
  tenant database-selection middleware. The authenticated local new-case screen
  and its source/form-contract tests were checked instead.
- The documentation PDF template retains its self-contained document stylesheet
  for Dompdf compatibility. It is not a browser application theme layer.

## Consolidation and compatibility

The browser loads **one custom Solent theme bundle**,
`public/assets/css/solent-theme.css`. Its source has one entry and thirteen imports
so ownership remains clear. Bootstrap, icon fonts, DataTables, galleries and other
vendor styles remain independent dependencies. Combining vendors into the theme
or deleting their integration hooks would not improve this migration.

Seventeen superseded application CSS assets were removed, including
`theme.css`, `callouts.css`, `ysh-custom-css/dialog.css`, `custom-styling.css`,
`brand-overrides.css`, `solent-demo.css`, `rtl.css`, `site-typography.css`,
`solent-quick-nav.css`, `elegant-dashboard.css`, `solent-case-workflows.css`,
`admin-production-control-v2.css`, `employee-production-board-v2.css`,
`timeline.css`, `public/css/ysh-custom-css/machine-images.css`, `picker.css` and
`blank_page_style.css`. Their required geometry has an explicit new source owner.
The obsolete `layouts/dynamicStyling.blade.php` layer was also removed.

Feature style blocks were externalized and scoped. Shared report blocks were
consolidated; exact duplicate/superseded rules were removed. Fixed application
colors now live in tokens. Encoded SVG icons, dynamic status/tag colors and
runtime geometry are intentional exceptions. Tenant document watermark URLs
remain runtime CSS variables; they are not duplicated stylesheet layers.
The map legend retains its existing blue data scale through chart tokens, rather
than converting meaningful data colors into neutral panel surfaces. External
map metadata/geometry availability remains a separate runtime dependency.

Existing checkbox, tab, modal, dropdown, filter, form-name and table-ID contracts
were preserved. The date-picker JavaScript change clears Tether's measurement
cache and repositions after opening/expansion: a hidden popup otherwise retains
zero-width geometry. Its report script URLs are versioned with Mix.

Password recovery now uses Laravel's translation helper and guards the optional
registration route; the local guest fixture exposed the previous unavailable
gettext helper/registration-link errors. No new registration route was added.

Risks still requiring data/role-specific validation are Bootstrap dropdown versus
scroll-container clipping, server-side DataTables with different data volumes,
dynamic Selectpicker labels, gallery overlays, legacy Macaw tabs, tenant branding
variants, production write actions and printed pagination. Shared CSS cannot
prove those workflows by itself.

## Migration phase record

| Phase | Dependencies | Implemented scope and acceptance | Relative scope |
| --- | --- | --- | --- |
| 1. Tokens/foundations | Canonical CRM audit | Central palette/type/spacing; all theme variable references valid; production CSS build passes | Medium |
| 2. Shell/mobile navigation | 1 | Shared staff/portal/document shells, neutral sidebar/topbar, retained route/permission structure; mobile drawer works without document overflow | Large |
| 3. Shared components | 1–2 | Headers, panels, controls, form validation, statuses, alerts and dialogs; existing form/JS contracts retained | Large |
| 4. Tables/filters | 3 | DataTables controls, local scrolling, pagination, select controls and range picker; representative interactions pass | Large |
| 5. Auth/dashboard | 1–4 | Login/recovery/platform surfaces and dashboard; logo/metrics structure retained | Medium |
| 6. Cases/production | 1–4 | Forms/detail/action views, new/classic boards and compact production detail panels; phone geometry and source contracts pass | Very large |
| 7. Deliveries/dialogs | 4, 6 | Schedule, vouchers and operational modal surfaces; populated schedule controls pass | Medium |
| 8. Clients/finance | 3–4, 7 | Clients, statements, invoices, payments and standalone print documents; responsive widths and original A4/A6 page declarations preserved | Large |
| 9. Reports/settings/users/catalogs | 3–4 | Shared report CSS, filters, configuration, permissions forms, catalog forms and platform admin; source ownership centralized | Large |
| 10. Remaining active layouts | 1–9 | Portal, monitor, status/recovery, welcome and shared older layouts; fixture matrix has no document overflow | Medium |
| 11. Retire old styling | 1–10 | Superseded application CSS and dynamic override view removed; ownership catalog, color/variable audit and scoped diff check pass | Large |

The relative scope column describes implementation complexity, not a percentage
of screens functionally verified. Later discoveries are integrated into their
owning module rather than a new permanent override sheet.

## Verification matrix and results

| Coverage | 360 | 390 | 430 | 768 tablet | 1440 desktop |
| --- | --- | --- | --- | --- | --- |
| 55 authenticated main screens | Pass | Pass + screenshots | Pass | Pass | Pass + screenshots |
| Invoice, receipt and statement documents | Pass | Pass + screenshots | Pass | Not separately run | Pass + screenshots |
| 15 alternate-layout presentation fixtures | Pass | Pass + screenshots | Pass | Pass | Pass + screenshots |
| Date preset/custom/cancel popup | Pass | Pass | Pass | Inherited layout only | Pass |
| Production detail panel | Pass | Pass + screenshot | Pass | Inherited layout only | Pass + screenshot; persistent inline detail |

There were **275 main authenticated screen/width checks**, **12 financial document
checks** and **75 fixture checks**, with no document-level horizontal overflow.
These are browser emulation checks, not physical phone/keyboard testing.
Table-local overflow is deliberately allowed so dense financial/operational rows
remain available without adding extra action steps.

Authenticated interactions covered navigation/drawer and quick actions,
Selectpicker opening, case columns menu, units-dialog open/close/fit, delivery
page size/search/pagination, production search empty/recovery and detail panels,
date-range preset/custom/cancel, and material toggle state/contrast. Forms were
rendered and their existing contract tests run; business mutations were not
submitted. Named print pages and shell hiding were checked using print media;
physical paper output is not claimed from that check.
The dashboard map also loaded all twelve region paths locally after the final
visual correction. Its legend and loading palette passed at all five widths with
no document overflow; nonempty heatmap values and drill-down were not exercised.

- `npm run production`: passed. The existing Browserslist age warning remains.
- `php artisan view:cache`: passed; compiled Blade PHP syntax checks passed.
- Relevant focused Laravel suite: **71 tests / 825 assertions passed**, including
  existing mobile layout regressions, theme integration, case/production forms,
  users/materials, reports, financial printing, authentication and Arabic markup.
- `node --check public/assets/js/datePicker.js`: passed.
- Theme variable audit: no missing tokens or malformed `var()` calls.
- Final color/source inventory and scoped `git diff --check`: passed.
- Extended historical selection: **3 stale assertions remain** (dashboard
  delivery-days marker, literal default voucher logo, old `DEMO` text). Their
  expected content is already absent from the starting commit; the current
  tenant-aware logo and existing watermark content were preserved.

### Evidence and reproducible tools

- `output/playwright/full-browser.json`, `print-browser.json`, `extra-layouts.json`
- `output/playwright/dashboard-map-browser.log` (final map presentation check)
- `output/playwright/full-theme-tests.log` / `.xml`, `extended-theme-tests.log`
- `output/playwright/theme-style-report.json`, `style-inventory.json`, `restyle-routes.json`
- Screenshots: `output/playwright/full-*-390.png`, `full-*-1440.png`, `fixture-*.png`
- Read-only browser scripts: `work/verify-solent-{full-theme,full-controls,auth-controls,print,extra-layouts}.js`
- Synthetic fixture renderer: `work/extend-theme-fixtures.php`; fixtures never
  create records or establish actual alternate-role authentication.
- Source audits: `work/audit-solent-styles.py`, `work/theme-style-report.cjs`,
  `work/check-theme-variables.cjs`.

The correct local checkout is `http://solent.test`. No hostname or live settings
were changed to compensate for the other `.env` hostname.

## Completion boundary

The local UI implementation is complete when all supported layouts consume the
central theme, feature CSS has one documented owner, obsolete application sheets
are retired, Solent identity/navigation/contracts remain intact, mobile geometry
passes, the build and relevant regressions pass, and remaining verification gaps
are stated accurately. Those implementation conditions are met here.

Full operational sign-off additionally needs authenticated client/platform/driver
role checks, disposable data-writing workflow tests, nonempty report scenarios,
tenant-brand variations, real phone keyboard/sticky behavior and printed page
inspection. These were not represented as verified by static fixtures or by
unauthenticated renders. All work remains local and reviewable.
