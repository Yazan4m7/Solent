# Solent theme refinements

Current visual overrides: `resources/css/solent/theme-overrides.css`, imported last. Cairo default: `resources/css/solent/tokens.css`. Requested version text and default sidebar logo are updated in their existing Blade/configuration files. No business logic or routes changed.

## Implemented

- Version 1.3, updated Nov 2026.
- Supplied horizontal Solent SVG, recolored warm brown, replaces the default sidebar icon. Tenant-specific logos remain supported.
- Cairo throughout website text; icon font families remain intact.
- All nine existing stage cards fit in one desktop row, wrapping on narrow screens without horizontal scrolling.
- Configuration list containers use a fixed 620px height with internal scrolling for longer lists.
- Table headers use a distinct darker stone tint. DataTables sort background icons do not repeat, including invoices and payments.
- Desktop queue/detail panels expanded to 680–1000px; removed the detail wrapper's 32px internal padding.
- Contained search icon, 13px due count, and stronger queue edge contrast.

## Verification

Production build passed. Seven existing production-control/theme regression tests passed (101 assertions). CSS variables resolve and branding PHP syntax passes. Browser presentation fixtures verified all nine stage cards fit (1500px client and scroll widths on desktop; 302px client and scroll widths on mobile), a 595px usable details body, 620px Users/Tags containers, Cairo, version text, the new SVG, and non-repeating sort arrows on invoices/payments. Authenticated live review was unavailable because the local browser session returned to sign-in; no authentication behavior was changed.

The original color pass also included the earlier 55-screen geometry audit. Later spacing/size requests intentionally change geometry only in the requested components.

## Selectors

### 1

```css
:root
```

### 2

```css
body.solent-theme :is(.card, .kt-portlet, .portlet, .invoice-box),
    body.solent-theme :is(.pc-page-header, .pc-stage-navigator, .pc-control-deck, .pc-panel, .pc-empty-page, .epb-summary-card, .epb-section, .case-monitor-card)
```

### 3

```css
body.solent-theme :is(.card, .kt-portlet, .portlet, .invoice-box, .case-monitor-card):hover
```

### 4

```css
body.solent-theme :is(.btn-primary, .pc-button--primary, .pc-assignment-form button, .epb-button--primary, .material-action--primary),
    .solent-status :is(.btn.primary, button[type="submit"]),
    body.login-page .signin-btn,
    body.platform-login .platform-login__submit
```

### 5

```css
body.solent-theme :is(.btn-primary, .pc-button--primary, .pc-assignment-form button, .epb-button--primary, .material-action--primary):not(:disabled):not(.disabled):is(:hover, :active),
    .solent-status :is(.btn.primary, button[type="submit"]):not(:disabled):hover,
    body.login-page .signin-btn:not(:disabled):hover,
    body.platform-login .platform-login__submit:not(:disabled):is(:hover, :active)
```

### 6

```css
body.solent-theme :is(.btn, .pc-button, .epb-button, .pc-assignment-form button, .material-action):not(:disabled):not(.disabled):hover
```

### 7

```css
body.solent-theme :is(.btn, .pc-button, .epb-button, .epb-icon-button, .pc-stage-card, .epb-stage-card, .pc-status-toggle__button, .pc-due-toggle, .material-action, .operations-view-toggle a, .pc-assignment-form button):focus-visible,
    .solent-status :is(.btn, button):focus-visible,
    body.login-page .signin-btn:focus-visible,
    body.platform-login .platform-login__submit:focus-visible
```

### 8

```css
body.solent-theme :is(.badge-success, .waitingBadge),
    body.solent-theme .case-monitor-card .badge-success
```

### 9

```css
body.solent-theme :is(.badge-primary, .badge-info, .activeBadge),
    body.solent-theme .case-monitor-card .badge-primary
```

### 10

```css
body.solent-theme .badge-danger,
    body.solent-theme .case-monitor-card .badge-danger
```

### 11

```css
body.solent-theme .badge-warning,
    body.solent-theme .case-monitor-card .badge-warning
```

### 12

```css
body.solent-theme .badge-secondary
```

### 13

```css
:is(.pc-stage-card[data-stage="design"], .epb-stage-card[data-epb-stage="1"])
```

### 14

```css
:is(.pc-stage-card[data-stage="milling"], .epb-stage-card[data-epb-stage="2"])
```

### 15

```css
:is(.pc-stage-card[data-stage="3d-printing"], .epb-stage-card[data-epb-stage="3"])
```

### 16

```css
:is(.pc-stage-card[data-stage="sintering"], .epb-stage-card[data-epb-stage="4"])
```

### 17

```css
:is(.pc-stage-card[data-stage="pressing"], .epb-stage-card[data-epb-stage="5"])
```

### 18

```css
:is(.pc-stage-card[data-stage="metal-work"], .epb-stage-card[data-epb-stage="9"])
```

### 19

```css
:is(.pc-stage-card[data-stage="finishing"], .epb-stage-card[data-epb-stage="6"])
```

### 20

```css
:is(.pc-stage-card[data-stage="quality-control"], .epb-stage-card[data-epb-stage="7"])
```

### 21

```css
body.solent-theme .pc-stage-card,
    body.solent-theme .epb-stage-card
```

### 22

```css
body.solent-theme .pc-stage-card:is(:hover, [aria-pressed="true"])
```

### 23

```css
body.solent-theme .pc-stage-card[aria-pressed="true"]
```

### 24

```css
body.solent-theme .epb-stage-card[aria-pressed="true"]
```

### 25

```css
body.solent-theme .pc-stage-card[aria-pressed="true"]::after
```

### 26

```css
body.solent-theme .pc-stage-card .pc-stage-card__icon
```

### 27

```css
body.solent-theme .pc-stage-card:hover
```

### 28

```css
body.solent-theme .pc-stage-card[aria-pressed="true"]:hover
```

### 29

```css
body.solent-theme .epb-stage-card:hover
```

### 30

```css
body.solent-theme .epb-stage-card[aria-pressed="true"]:hover
```

### 31

```css
.pc-stage-card__metrics span:first-child
```

### 32

```css
.pc-stage-card__metrics span:last-child
```

### 33

```css
.pc-stage-card__metrics b
```

### 34

```css
body.solent-theme .pc-status-toggle__button--ready strong
```

### 35

```css
body.solent-theme .pc-status-toggle__button--active strong
```

### 36

```css
body.solent-theme :is(.pc-status-toggle__button[aria-pressed="true"], .operations-view-toggle a[aria-current="page"], .macaw-aurora-tabs [role="tab"][aria-selected="true"], .macaw-silk-tabs [role="tab"][aria-selected="true"])
```

### 37

```css
body.solent-theme .pc-status-toggle__button[aria-pressed="true"] strong
```

### 38

```css
.pc-stage-card[data-ready="0"] .pc-stage-card__metrics span:first-child,
    .pc-stage-card[data-active="0"] .pc-stage-card__metrics span:last-child,
    .pc-board:has(.pc-stage-card[aria-pressed="true"][data-ready="0"]) [data-pc-summary="ready"],
    .pc-board:has(.pc-stage-card[aria-pressed="true"][data-active="0"]) [data-pc-summary="active"],
    .pc-board:has(.pc-stage-card[aria-pressed="true"][data-due="0"]) .pc-due-toggle,
    .pc-board:has(.pc-stage-card[aria-pressed="true"][data-due="0"]) [data-pc-summary="due"]
```

### 39

```css
body.solent-theme .sidebar
```

### 40

```css
body.solent-theme .sidebar .nav li.active > a
```

### 41

```css
[dir="rtl"] body.solent-theme .sidebar .nav li.active > a
```

### 42

```css
body.solent-theme .sidebar .solent-sidebar-nav > li.active > a::before
```

### 43

```css
.pc-case-card-wrap[data-state="waiting"]
```

### 44

```css
.pc-case-card-wrap[data-state="active"]
```

### 45

```css
.epb-case-card[data-epb-group="queue"]
```

### 46

```css
.epb-case-card[data-epb-group="active"]
```

### 47

```css
body.solent-theme .pc-case-card
```

### 48

```css
body.solent-theme .epb-case-card
```

### 49

```css
body.solent-theme .pc-case-card:hover
```

### 50

```css
body.solent-theme .epb-case-card:hover
```

### 51

```css
body.solent-theme .pc-case-card[aria-current="true"]
```

### 52

```css
body.solent-theme .pc-case-card[aria-current="true"]:hover
```

### 53

```css
body.solent-theme .pc-case-card[aria-current="true"]::before
```

### 54

```css
body.solent-theme .epb-case-card:focus-within
```

### 55

```css
[dir="rtl"] body.solent-theme .pc-case-card
```

### 56

```css
[dir="rtl"] body.solent-theme .epb-case-card
```

### 57

```css
[dir="rtl"] body.solent-theme .pc-case-card:hover
```

### 58

```css
[dir="rtl"] body.solent-theme .epb-case-card:hover
```

### 59

```css
[dir="rtl"] body.solent-theme .pc-case-card[aria-current="true"]
```

### 60

```css
[dir="rtl"] body.solent-theme .pc-case-card[aria-current="true"]:hover
```

### 61

```css
[dir="rtl"] body.solent-theme .epb-case-card:focus-within
```

### 62

```css
body.solent-theme :is(.pc-due-badge, .delivery-date-pill)
```

### 63

```css
body.solent-theme .delivery-date-pill--late
```

### 64

```css
body.solent-theme .delivery-status--success
```

### 65

```css
body.solent-theme .delivery-status--active
```

### 66

```css
body.solent-theme .delivery-status--danger
```

### 67

```css
.pc-detail-stage--waiting strong
```

### 68

```css
.pc-detail-stage--waiting strong i
```

### 69

```css
.pc-detail-stage--active strong
```

### 70

```css
.pc-detail-stage--active strong i
```

### 71

```css
.pc-case-jobs > span
```

### 72

```css
body.solent-theme .alsolent-job-type
```

### 73

```css
body.solent-theme .alsolent-job-units
```

### 74

```css
body.solent-theme .delivery-units-pill
```

### 75

```css
body.solent-theme :is(input.form-control, select.form-control, textarea.form-control, .bootstrap-select > .dropdown-toggle, .dataTables_filter input, .dataTables_length select, .pc-search input, .pc-assignment-form select, .pc-note-composer textarea, .epb-note-form textarea, .material-input)
```

### 76

```css
body.solent-theme :is(input.form-control, select.form-control, textarea.form-control, .bootstrap-select > .dropdown-toggle, .dataTables_filter input, .dataTables_length select, .pc-search input, .pc-assignment-form select, .pc-note-composer textarea, .epb-note-form textarea, .material-input):focus
```

### 77

```css
body.solent-theme .form-control.is-invalid
```

### 78

```css
body.solent-theme .form-control.is-valid
```

### 79

```css
body.login-page .input-wrapper input,
    body.platform-login .platform-login__input input
```

### 80

```css
body.login-page .input-wrapper input:focus,
    body.platform-login .platform-login__input input:focus
```

### 81

```css
body.solent-theme :is(.alert-success, .epb-toast[data-epb-tone="success"])
```

### 82

```css
body.solent-theme .alert-warning
```

### 83

```css
body.solent-theme :is(.alert-danger, .epb-toast[data-epb-tone="error"])
```

### 84

```css
body.solent-theme :is(.alert-info, .epb-toast:not([data-epb-tone]))
```

### 85

```css
[dir="rtl"] body.solent-theme :is(.alert-success, .epb-toast[data-epb-tone="success"])
```

### 86

```css
[dir="rtl"] body.solent-theme .alert-warning
```

### 87

```css
[dir="rtl"] body.solent-theme :is(.alert-danger, .epb-toast[data-epb-tone="error"])
```

### 88

```css
[dir="rtl"] body.solent-theme :is(.alert-info, .epb-toast:not([data-epb-tone]))
```

### 89

```css
body.solent-theme table :is(thead th, thead td)
```

### 90

```css
body.solent-theme table tbody tr:not(.selected):not(.table-danger):not(.table-warning):not(.table-success):hover > *
```

### 91

```css
body.solent-theme .clients-index-page #my-table thead th
```

### 92

```css
body.solent-theme .clients-index-page #my-table tbody td
```

### 93

```css
body.solent-theme .clients-index-page #my-table tbody tr:not(.selected):nth-child(odd) > td
```

### 94

```css
body.solent-theme .clients-index-page #my-table tbody tr:not(.selected):nth-child(even) > td
```

### 95

```css
body.solent-theme .clients-index-page #my-table tbody tr:not(.selected):hover > td
```

### 96

```css
body.solent-theme .clients-index-page #my-table tbody td:first-child
```

### 97

```css
body.solent-theme .clients-index-page #my-table tbody td:nth-child(2)
```

### 98

```css
body.solent-theme .clients-index-page #my-table tbody td:nth-child(3),
    body.solent-theme .clients-index-page #my-table tbody td:nth-child(4)
```

### 99

```css
body.solent-theme .clients-index-page #my-table tbody td:nth-child(5)
```

### 100

```css
body, body :is(input, button, select, textarea, table, th, td, a, p, label, h1, h2, h3, h4, h5, h6, small, strong, dt, dd, div),
    body span:not([class*="fa"]):not([class*="icon"])
```

### 101

```css
body.solent-theme .korvion-sidebar-logo-full--solent
```

### 102

```css
body.solent-theme .korvion-sidebar-logo
```

### 103

```css
body.solent-theme[data-theme-screens] table thead :is(th, td),
    body.solent-theme .case-monitor-card .card-header,
    body.solent-theme .case-monitor-header
```

### 104

```css
body.solent-theme table.dataTable thead th
```

### 105

```css
[dir="rtl"] body.solent-theme table.dataTable thead th
```

### 106

```css
body.solent-theme .m-b-30:has(.solent-config-create-row),
    body.solent-theme .m-b-30:has(a[href$="/users/new"])
```

### 107

```css
body.solent-theme .pc-search > :is(i, svg)
```

### 108

```css
body.solent-theme .pc-search input
```

### 109

```css
body.solent-theme .pc-due-toggle strong
```

### 110

```css
body.solent-theme .pc-due-toggle[aria-pressed="true"] strong
```

### 111

```css
body.solent-theme .pc-queue-panel
```

### 112

```css
body.solent-theme .pc-case-list
```

### 113

```css
body.solent-theme .pc-stage-strip
```

### 114

```css
body.solent-theme .pc-stage-strip
```

### 115

```css
body.solent-theme .pc-stage-card
```

### 116

```css
body.solent-theme .pc-stage-card__icon
```

### 117

```css
body.solent-theme .pc-stage-card__copy strong
```

### 118

```css
body.solent-theme .pc-stage-card__metrics
```

### 119

```css
body.solent-theme .pc-stage-card__metrics span
```

### 120

```css
body.solent-theme :is(.pc-queue-panel, .pc-detail-panel)
```

### 121

```css
body.solent-theme .pc-detail-placeholder
```

