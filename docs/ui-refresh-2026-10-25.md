# Solent UI fixes — local verification

Implemented locally on 25 October 2026. Nothing was deployed. Existing work in this checkout was preserved.

## Requested changes

1. Removed the password recovery link from the login screen.
2. Configured demo websites show sample data ON by default, with the switch locked to their isolated demo context. Other websites retain their real-data default. Preview availability is checked before offering the switch. An unavailable preview reached from a stale page returns to the dashboard without the old error flash or changing the selected database.
3. Added `#a39e90` as a detail color and used darker warm-gray variants for readable actions, links and charts.
4. Combined the delivery title and filters into one responsive header, with full-width date controls and stacked actions on phones.
5. Removed the outer doctors-page wrapper. Its filter, balance and table cards now sit directly on the page background. Removed the extra form-control frame around Bootstrap Select controls.
6. Restored live-monitor stage headings; collapsed DataTables' duplicate sizing header; made cards responsive; wrapped names and corrected unit-cell padding. Doctor names appear above patient names on narrow screens.
7. Restored readable classic-stage cards, labels and SVG icons.
8. Set Bootstrap backdrops to black at 70% opacity. Shared custom overlays use the same color, including the case panel, Blackbox and SweetAlert backdrops. Fixed the white-on-white case-modal close button.
9. Added a white map card with matching padding, border and shadow. The map fits inside its container instead of cropping the country outline.
10. Strengthened success-alert background, text and leading border.
11. Fixed language-switch URLs after transport query parameters are removed. Switching preserves page filters and works repeatedly in both directions.
12. Added a disabled AI Agent item immediately below Stock, with a Soon badge and Arabic label.
13. Increased shared text, surface, border and shadow contrast while retaining the existing layout and semantic status colors.

## Verification

- Production asset compilation passed; Blade compilation passed; PHP syntax checks passed.
- Theme-variable audit reported no missing or invalid variables.
- 58 focused tests passed with 487 assertions, including preview ownership/readiness, unchanged real records, demo default state and language URL regression coverage.
- Browser checks covered Home, Delivery Schedule, Doctors, Live Monitor, Classic Operations, New Operations and New Case at 360, 390, 430, 768 and 1440 pixels: all 35 combinations returned HTTP 200, without document-level horizontal overflow or JavaScript page errors.
- Arabic checks on Classic Operations, Delivery Schedule and Doctors at 390 pixels had RTL direction and no horizontal overflow.
- Repeated desktop and phone-sidebar language switches persisted after reload; the classic-view filter was preserved.
- Case and map dialogs at 360 and 1440 pixels stayed inside the viewport. Computed Bootstrap backdrop color was `rgb(0, 0, 0)` with opacity `0.7`.
- The doctor picker had no nested Bootstrap Select control and one visible search input. Guest login had no recovery link.
- Demo-host defaults were verified through render and middleware tests; no production demo-host browser check was performed.

Screenshots and browser logs are in `output/playwright/ui-final-*` and `output/ui-refresh-20261025/`.

## Existing verification limitations

The wider 60-test selection still has two older source-assertion failures in `DashboardScopedMarkupTest`:

- `test_dashboard_prioritizes_map_revenue_and_modern_order_trend` expects the obsolete `data-dashboard-delivery-days` marker, already absent in the starting markup. It also assumes hard-coded purple chart colors, which this change replaces with theme tokens.
- `test_delivery_voucher_uses_the_solent_logo` expects a literal asset path in the voucher source, while its current branding is resolved elsewhere. The voucher was not changed for this request.

These two assertions were excluded from the passing 58-test selection and were not rewritten. The live-monitor page also requests an existing external Font Awesome kit that returns HTTP 403; this was present before these changes.

Verification used a desktop browser with responsive viewports, not physical phones. Business-write actions, other roles and production tenant configurations were not exercised.
