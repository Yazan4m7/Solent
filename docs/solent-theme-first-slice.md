# Solent theme: first implementation slice

> Historical first-slice record. Superseded by [the full local migration report](solent-theme-migration.md).

Implemented locally on 2026-10-13. This is approximately the first 35% of the
planned migration, measured by the shared foundational work, not by counting
screens as fully redesigned. Production workflows, guards, permissions, routes,
form payloads and JavaScript handlers retain their existing contracts.

## Delivered scope

| Plan phase | Delivered in this slice | Still pending |
| --- | --- | --- |
| 1. Foundations | Central tokens; CRM neutral surfaces, text, borders and semantic palette; Solent purple; English system typography and Arabic Cairo; spacing and radii; production CSS build and versioned asset | Further feature-specific hardcoded color replacement |
| 2. Shell | Light sidebar; restrained selection; quieter search and profile treatments; inline sidebar CSS moved to the central source; existing responsive geometry and all navigation retained | Further drawer focus/inert enhancements and dedicated role/browser coverage |
| 3. Shared UI | Cards, headings, action hierarchy, Bootstrap 4 buttons/forms/validation, badges, alerts, tabs and basic modal surfaces | Feature-specific custom dialogs, reusable page-header/form markup adoption |
| 4. Tables | Neutral headers, subtle rows, readable pagination/focus, plugin controls; case-list length selector restored on mobile; 44px mobile controls | Per-screen table/financial/report filter consolidation |
| 5. Auth/dashboard | Staff and platform login surfaces; existing logo assets and product names retained; dashboard palette, borders, shadow and typography adapted without changing its grid or charts | Password recovery, portal authentication, alternate-role coverage and further dashboard refinement |

Case details, production boards, delivery workflows, financial screens, reports,
settings, inventory placeholders, portal/monitor/print layouts and remaining
feature geometry need their later planned passes. They may inherit shared tokens
or components; that does not constitute full migration or functional verification.

## Source ownership

- `resources/css/solent/theme.css`: compile entry; imports the five source modules.
- `tokens.css`: design primitives plus compatibility aliases such as `--main-blue`.
- `shell.css`: migrated existing sidebar/topbar/drawer geometry and visual rules.
- `components.css`: shared Blade/Bootstrap/DataTables visual primitives.
- `auth.css` and `platform-auth.css`: existing login structure with adapted surfaces.
- `webpack.mix.js`: CSS-only build, versioning and production notification suppression.
- `public/assets/css/solent-theme.css` and `public/mix-manifest.json`: generated output.
- `resources/views/layouts/app.blade.php`: one versioned theme include and theme body scope.
- `resources/views/layouts/navbars/leftsidebar.blade.php`: navigation/permissions remain here; CSS is extracted.
- Both login Blade views consume the compiled theme; form IDs, CSRF, actions and scripts remain.
- `public/assets/css/elegant-dashboard.css`: scoped geometry retained; cosmetics consume tokens.

Removed the duplicate brand include and the sidebar-fix include from the main
layout. The sidebar's essential `max-height: none` rule is carried into the new
shell, preventing vendor CSS from clipping the navigation scroll region.
Superseded global foundation/component blocks were removed from brand-overrides
and solent-demo. Their remaining plugin positioning and feature geometry are
retained for later migration. Site typography's old table/status treatment is
scoped to unmigrated layouts with `body:not(.solent-theme)`.

No Vue/Inertia migration, plugin upgrade, JavaScript rewrite, CSS zoom, transform
scaling, new navigation destinations or additional operational clicks were added.

## Verification

- `npm run production`: passed; generated CSS and version manifest. Existing
  Browserslist database age warning remains; dependencies were not updated.
- `php artisan view:cache`: passed.
- PHP/JS syntax and scoped `git diff --check`: passed.
- 31 focused Laravel tests / 264 assertions passed, including the six existing
  mobile regressions, new theme integration coverage, login branding, quick
  navigation, case form contracts, invoices and route/view repairs.
- Extended 48-test selection: 44 passed; four existing markup expectations fail:
  dashboard delivery-days marker, hardcoded voucher logo, old DEMO watermark,
  and literal untranslated monitor Status header. The expected marker/logo/
  watermark/header are already absent from the starting commit. Source files
  for the dashboard/voucher/monitor contracts were not altered by this slice.
- An additional HTTP new-case test cannot use the isolated SQLite setup: tenant
  data middleware selects `solent_preview_...` as a database, producing 503 before
  the view can render. Its form-contract tests pass; authenticated rendering is
  not claimed from this failure or from static fixtures.
- Browser matrix: seven real Blade fixture screens (staff/platform login,
  dashboard, cases, invoices, deliveries, classic operations) at 360, 390, 430,
  768 and 1440px: 35 layout checks passed. No document-level horizontal overflow;
  desktop content clears the sidebar; sidebar scroll regions remain usable.
- Populated synthetic cases: DataTables page size, local search, pagination,
  viewport-contained column menu, and mobile drawer open/close passed.
- Screenshots at 390 and 1440px for each of the seven fixtures, plus a 390px
  drawer screenshot, are saved under `output/playwright/theme-*.png`.
- The verified local checkout is `http://solent.test`; `.env`'s other hostname
  resolves to a different checkout. The hostname itself is not a theme defect.
  Staff login was inspected in Arabic and English.

### Authenticated follow-up, 2026-10-13

The supplied local account authenticated successfully as an administrator. Its
new session defaulted to sample mode and returned the existing 503 sample-data
unavailable page. The normal **Return to real data** control changes only the
session preference; after using it, the screens below returned HTTP 200.
No business records were created, edited or deleted.

| Authenticated screen | Widths checked | Data/coverage limit |
| --- | --- | --- |
| Main dashboard | 360 / 390 / 430 / 768 / 1440 | Current metrics are zero; no revenue calculations verified |
| Cases | Same five widths | Current default filters return zero rows |
| Operations, default board | Same five widths | Render/layout only; production transitions not exercised |
| Operations, classic board | Same five widths | Populated stage tables render; no assignment or completion performed |
| New case | Same five widths | Form and units dialog render; no submission performed |
| Delivery schedule | Same five widths | 33 rows; page size, pagination and search exercised |
| Clients | Same five widths | Render/filter controls only |
| Invoices | Same five widths | Current default filters return zero rows |
| Materials report | Same five widths | Current default filters return zero rows |

All 45 authenticated screen/width combinations had no document-level horizontal
overflow. Screenshots at 390 and 1440px are under `output/playwright/auth-*.png`.
Mobile DataTables length/search controls remain visible where the existing screen
enables them; existing hidden controls on invoices/report/stage tables were not
independently redesigned. Visible mobile form inputs use at least 16px text.
Arabic desktop content clears the right-hand sidebar.

Authenticated delivery controls changed page size from 25 to 10, advanced to rows
11–20 of 33, and filtered a clinic name to three results. Mobile drawer opening,
report submenu expansion, drawer closing, quick navigation, case columns menu
and Bootstrap selectpicker opening/closing passed.

The Arabic case-columns menu exposed a pre-existing physical-left alignment
problem. The existing mobile rule now uses logical inline positioning to fit both
LTR and RTL. It fits at 360, 390 and 430px. The existing mobile regression
expectation was updated; 8 mobile/theme tests and 66 assertions passed after this
change, and Blade caching passed again.

The new-case units dialog opens, fits horizontally and vertically, and closes at
360, 390, 430 and 1440px. Laravel's development debug toolbar initially intercepted
its footer button; the toolbar was closed through its own UI before verifying
modal interaction. This is a local development overlay, not a theme change.

Evidence: `output/playwright/auth-matrix.log`, `auth-matrix.json`,
`auth-controls.log`, and the authenticated screenshots. Reusable local-only
read-only scripts: `work/verify-solent-auth-theme.js` and
`work/verify-solent-auth-controls.js`; they require an already signed-in CLI
session and contain no credentials.

Persistent business workflows, alternate roles, actual phone keyboard behavior,
sample-mode provisioning and production behavior remain unverified. These
read-only authenticated checks do not prove financial or production mutations.

## Reproduce the browser checks

```powershell
$env:SOLENT_PREVIEW_DIR='output/playwright/fixtures'
php work/render-mobile-previews.php
php -S 127.0.0.1:8001 -t output/playwright/fixtures
```

In a separate terminal, using the installed Playwright CLI:

```powershell
playwright-cli -s=solent-theme open http://127.0.0.1:8001/cases.html --browser msedge
playwright-cli -s=solent-theme run-code --filename work/verify-solent-theme.js
playwright-cli -s=solent-theme close
```

The fixture renderer creates synthetic rows only. Its browser run does not submit
application forms or write business records. Generated previews and test logs
remain review artifacts; the tracked historical previews were restored.

## Release boundary

These theme changes are local and uncommitted. The Git remote and live server
remain on the previously deployed `2650c24` release. Before deployment, verify
authenticated roles and representative production operations against real test
fixtures, then publish the Blade/CSS sources, generated asset and matching manifest
together. Build before `view:cache`, and keep a backup of the prior release.
