# Solent final UI pass

The reference screenshots supplied the spacing, typography, card hierarchy, restrained color, outline navigation icons and table treatment. Solent retains its own branding, Arabic and English layouts, JOD figures and Laravel Blade templates.

## Changes by page

| Page or view | Final-pass changes |
| --- | --- |
| Home dashboard | Shared outline shell icons, stronger focus and muted-text contrast, mobile quick-navigation labels and action feedback. |
| Cases list | Removed unused spacer markup, brought filter and results panels onto the same spacing and shadow tokens, and localized date-type options. Search and pagination stay attached to the existing DataTable. |
| Global search, rejected cases, deleted cases | Reused the shared results panels, table controls, contrast and localized shell. |
| New case | Shared field boundary, focus, disabled and loading states. Mobile quick links keep their labels inside the viewport. |
| View case | Aligned detail heading and action tiles with the shared radius and spacing tokens. Preserved the case identity in the printable sheet and removed forced page breaks. |
| Edit, repeat, reject, modify and redo case | Shared field, focus, disabled and processing states preserve the existing forms. |
| Operations, classic and current | Localized the view switcher, corrected the selected navy control in dark mode and retained stage metrics and existing production actions. |
| Lab workflow and employee boards | Inherited the shared state and input styling, direction-aware shell and mobile quick-navigation improvements. |
| Live monitor | Inherited the shared shell and field contrast. Existing DataTables scrolling and refresh code remain in place. |
| Deliveries | Detail and action surfaces use shared spacing and icon sizes. The existing date filter and results layout remain in place. |
| Delivery voucher | Shared detail heading and rail styling. Print hides workspace actions and retains the named voucher page size. |
| Clients list | Stronger filter-context contrast, shared field boundaries and continued horizontal table scrolling. |
| Create and edit client | Shared input, accessible focus and disabled styling. The detail rail and its actions use shared spacing. |
| Client statement | Shared shell and numeric isolation. Existing statement print rules remain in place. |
| Invoices and create invoice | Shared field, focus and state styling. Document printing hides workspace controls and supports repeating table headers and intact rows. |
| Payments, collector payments, receivables | Shared field and focus styling with the existing filters, tables and dialogs. |
| Units, jobs, QC, remakes, materials and implants reports | Shared input and focus styling with the existing filters, charts and exports. |
| Users and permission presets | Shared focus, field and state styling. Existing permissions and form names remain in place. |
| Materials, job types, tags, implants, failure causes and shades | Shared form and table-control styling across list, create and edit views. |
| System configuration and mobile access stats | Shared input and workspace states, with mobile quick-navigation labels in view. |
| Staff sign-in, password reset and portal sign-in | Inherited shared theme tokens where those screens already use them. Login designs keep their own layout. |
| Workspace placeholder, quick access, documentation and teeth picker | Shared styles apply where the view uses the workspace shell. Functional artwork and standalone layouts retain their own sizing. |

## Interaction and compatibility

- The mobile drawer takes focus when opened, contains keyboard focus and restores focus on close. Workspace popovers and Bootstrap dialogs support Tab wrapping and Escape. Search and sidebar shortcuts continue to call the existing controls.
- Existing flash messages appear as dismissible success or error toasts. Notifications still expose the same session messages.
- The existing processing overlay shows skeleton bars and respects reduced motion. Its public show and hide methods are preserved.
- Screen navigation glyphs mirror in Arabic. Dates, times, phone, email and number inputs isolate left-to-right values. Explicit numeric displays and amount cells retain their existing decimal and sign handling.
- The full case sheet switches to A4 portrait. Invoice, voucher and label-specific paper rules remain in the existing print stylesheet or template.
- No application routes, form names, existing IDs, data hooks, APIs, database queries or workflow rules were intentionally changed.

## Browser matrix

Chromium against a temporary loopback PHP 8.2 server. Each screen ran at 375, 768, 1024 and 1440 px in Arabic and English, in light and dark mode.
The existing WAMP runtime emitted PHP deprecations into HTML, so its screenshots were excluded from verification.
The matrix measures viewport overflow, direction, theme, rail placement and exposed control names. It is not a complete screen-reader or WCAG audit.

| Screen | Tested path | Viewport measurements | Result |
| --- | --- | ---: | --- |
| Box sticker | `/case/15577/box-sticker` | 16 | Loaded in all combinations. |
| Case detail | `/view-case/15577/1` | 16 | Loaded in all combinations. |
| Case print invoice | `/case/15577/print-invoice` | 0 | The pending case has no invoice. Used a populated case for the separate print check. |
| Cases | `/cases?from=2026-10-01&to=2026-12-05&date_column=initial_delivery_date` | 16 | Loaded in all combinations. |
| Classic operations | `/operations-dashboard?view=classic` | 16 | Loaded in all combinations. |
| Clients | `/doctors/index` | 16 | Loaded in all combinations. |
| Collector payments | `/payments-with-collectors` | 16 | Loaded in all combinations. |
| Dashboard | `/main-dashboard` | 16 | Loaded in all combinations. |
| Deleted cases | `/cases/trashed-cases` | 16 | Loaded in all combinations. |
| Deliveries | `/delivery-schedule` | 16 | Loaded in all combinations. |
| Delivery board | `/Delivery/2` | 16 | Loaded in all combinations. |
| Dentist cases | `/dentist/cases` | 0 | Local data or runtime returned HTTP 500. |
| Dentist invoices | `/dentist/invoices` | 16 | Loaded in all combinations. |
| Dentist payments | `/dentist/payments` | 16 | Loaded in all combinations. |
| Design board | `/design/2` | 16 | Loaded in all combinations. |
| Documentation | `/documentation/features` | 16 | Standalone downloadable document route. |
| Edit case | `/case/view-for-editing/15577` | 16 | Loaded in all combinations. |
| Edit client | `/doctors/edit/8` | 16 | Loaded in all combinations. |
| Edit user | `/users/edit/53` | 16 | Loaded in all combinations. |
| Fail causes | `/f-cause/index` | 16 | Loaded in all combinations. |
| Finishing board | `/finishing/2` | 16 | Loaded in all combinations. |
| Implants | `/implants/index` | 16 | Loaded in all combinations. |
| Inventory placeholder | `/welcome-screen` | 16 | Loaded in all combinations. |
| Invoices | `/invoices?from=2026-10-01&to=2026-12-05` | 16 | Loaded in all combinations. |
| Job types | `/Job-type/index` | 16 | Loaded in all combinations. |
| Lab workflow | `/lab-workflow` | 16 | Redirected to Operations in every combination. |
| Login | `/login` | 16 | Loaded in all combinations. |
| Materials | `/materials` | 16 | Loaded in all combinations. |
| Milling board | `/milling/2` | 16 | Loaded in all combinations. |
| Mobile stats | `/mobile-access-stats` | 16 | Loaded in all combinations. |
| Modify case | `/cases/modify/15577` | 16 | Loaded in all combinations. |
| Monitor | `/cases-monitor` | 16 | Loaded in all combinations. |
| New case | `/new-case` | 16 | Loaded in all combinations. |
| New client | `/dentists/new` | 16 | Loaded in all combinations. |
| New fail cause | `/f-cause/new-view` | 16 | Loaded in all combinations. |
| New implant | `/implants/new-view` | 16 | Loaded in all combinations. |
| New invoice | `/create-invoice` | 16 | Loaded in all combinations. |
| New job type | `/Job-type/new-view` | 16 | Loaded in all combinations. |
| New material | `/material/new-view` | 16 | Loaded in all combinations. |
| New preset | `/permission-presets/create` | 16 | Loaded in all combinations. |
| New tag | `/tags/new-view` | 16 | Loaded in all combinations. |
| New user | `/users/new` | 0 | Local data or runtime returned HTTP 500. |
| Operations | `/operations-dashboard` | 16 | Loaded in all combinations. |
| Password reset | `/password/reset` | 16 | Loaded in all combinations. |
| Payments | `/payments/index` | 16 | Loaded in all combinations. |
| Platform databases | `/system/databases` | 0 | Unavailable under the test workspace and account. |
| Platform tenants | `/system/tenants` | 0 | Unavailable under the test workspace and account. |
| Portal dashboard | `/portal/dashboard` | 0 | Redirected to portal sign-in. A partner session was unavailable. |
| Portal login | `/portal/login` | 16 | Loaded in all combinations. |
| Presets | `/permission-presets` | 0 | Local data or runtime returned HTTP 500. |
| Pressing board | `/Pressing/2` | 16 | Loaded in all combinations. |
| Printing board | `/3d-printing/2` | 16 | Loaded in all combinations. |
| Qc board | `/QC/2` | 16 | Loaded in all combinations. |
| Quick access | `/quick-access-ds` | 16 | Loaded in all combinations. |
| Receivable payments | `/accountant/receivable-payments` | 16 | Loaded in all combinations. |
| Redo case | `/cases/redo/15577` | 16 | Loaded in all combinations. |
| Reject case | `/cases/reject/15577` | 16 | Loaded in all combinations. |
| Rejected cases | `/cases/rejected-cases` | 16 | Loaded in all combinations. |
| Repeat case | `/cases/repeat/15577` | 16 | Loaded in all combinations. |
| Report implants | `/reports/implants` | 16 | Loaded in all combinations. |
| Report jobs | `/reports/job-types` | 16 | Loaded in all combinations. |
| Report materials | `/reports/material` | 16 | Loaded in all combinations. |
| Report qc | `/reports/QC` | 16 | Loaded in all combinations. |
| Report remakes | `/reports/repeats` | 16 | Loaded in all combinations. |
| Report units | `/reports/num-of-units` | 16 | Loaded in all combinations. |
| Search | `/search?searchText=DEMO-015577` | 16 | Loaded in all combinations. |
| Settings | `/sys/config` | 16 | Loaded in all combinations. |
| Shades | `/shades` | 16 | Loaded in all combinations. |
| Sintering board | `/Sintering/2` | 16 | Loaded in all combinations. |
| Statement | `/clients/statement/8` | 16 | Loaded in all combinations. |
| Tags | `/tags/index` | 16 | Loaded in all combinations. |
| Teeth picker | `/t-p` | 16 | Contained horizontal scrolling retested after the matrix. |
| Users | `/users/index` | 16 | Loaded in all combinations. |
| Voucher | `/voucher/view/case/15577` | 16 | Loaded in all combinations. |

The audit used an existing staff administrator session. The platform administrator and authenticated partner portal views could not be verified in that session. The local user and preset screens that returned HTTP 500 require separate runtime or data verification.

Sampled contrast pairs meet AA for normal text. Muted text on inner surfaces measured 5.20:1 in light mode and 5.98:1 in dark mode. Default field borders measured 3.29:1 and 3.81:1 against field backgrounds. The set of sampled pairs does not establish app-wide AA compliance.

## Final verification

- 74 routes attempted. 66 distinct destination routes completed all 16 combinations at their expected URLs. Lab Workflow redirected to Operations and recorded 16 measurements there.
- The initial clean matrix found overflow only in the standalone teeth picker. After containment, the picker stayed within the viewport at all four widths and passed select and deselect with Enter and Space.
- Browser interaction checks passed for mobile drawer focus and Escape, account popover Tab wrapping, profile dialog focus and restoration, Ctrl+K, the theme switch, and the blocking loading skeleton.
- Inspected the rendered two-page A4 case sheet, one-page A4 billing invoice, one-page A6 case invoice and one-page 100 × 75 mm box sticker. The case sheet uses the existing history table in print to fit the full job and stage columns.
- Laravel Mix production build, Blade compilation, JavaScript syntax and scoped whitespace checks passed. Focused PHPUnit passed 15 tests and 138 assertions.
- The redesign keeps the existing payment words generator. It produces Arabic wording when a payment amount is entered, including on the English billing invoice.

## Changes that affect interaction or print

- The drawer prevents focus moving to the background. Workspace popovers and the profile dialog manage Tab and Escape without changing their actions.
- Flash alerts became dismissible toasts. Loading still calls the existing processing overlay methods.
- Add Doctor uses a single link instead of a nested button and link. The destination is identical.
- The tooth images can be operated by keyboard and report their existing selected state with aria-pressed.
- The case sheet uses A4 and prints static copies of the existing read-only fields. Invoices retain their existing A4 and A6 sizes and number calculations. The label retains the existing thermal paper size.
