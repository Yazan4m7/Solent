# Solent theme screen and route inventory

Generated on 2026-10-13 from the local source audit, installed routes and browser evidence.

The source scan contains **199 templates**, of which **125** have controller/auth/layout references. These references are candidates, not proof that a route is reachable under a particular guard or role. Archive, oldLayout, n and vendored template folders are excluded.

Installed routes include API endpoints, helpers and writes. Even a GET route can mutate data; this inventory does not authorize executing it. The browser scripts use an explicit whitelist of presentation routes.

## Authenticated main-screen evidence

| Screen | HTTP status | Widths | Overflow |
| --- | --- | --- | --- |
| dashboard | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| cases | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-case | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| case-detail | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| edit-case | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| repeat-case | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| reject-case | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| modify-case | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| redo-case | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| operations | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| classic-operations | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| deliveries | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| voucher | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| clients | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-client | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| invoices | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-invoice | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| payments | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| collector-payments | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| receivable-payments | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| report-units | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| report-jobs | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| report-qc | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| report-remakes | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| report-materials | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| report-implants | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| users | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-user | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| edit-user | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| materials | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-material | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| job-types | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-job-type | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| tags | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-tag | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| implants | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-implant | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| fail-causes | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| new-fail-cause | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| settings | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| mobile-stats | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| rejected-cases | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| deleted-cases | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| monitor | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| design-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| milling-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| printing-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| sintering-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| pressing-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| finishing-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| qc-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| delivery-board | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| statement | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| edit-client | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |
| inventory-placeholder | 200 | 360 / 390 / 430 / 768 / 1440 | None detected |

## Additional financial documents

| Screen | Widths | Result |
| --- | --- | --- |
| invoice | 360 / 390 / 430 / 1440 | Authenticated; no document overflow |
| payment-invoice | 360 / 390 / 430 / 1440 | Authenticated; no document overflow |
| statement-print | 360 / 390 / 430 / 1440 | Authenticated; no document overflow |

## Presentation fixtures

These verify layout only. They do not prove alternate-role authentication, permissions, email delivery, tenant provisioning or business persistence.

| Fixture | Widths | Overflow |
| --- | --- | --- |
| login | 360 / 390 / 430 / 768 / 1440 | None detected |
| platform-login | 360 / 390 / 430 / 768 / 1440 | None detected |
| platform-tenants | 360 / 390 / 430 / 768 / 1440 | None detected |
| platform-new-tenant | 360 / 390 / 430 / 768 / 1440 | None detected |
| platform-tenant | 360 / 390 / 430 / 768 / 1440 | None detected |
| platform-logo | 360 / 390 / 430 / 768 / 1440 | None detected |
| platform-databases | 360 / 390 / 430 / 768 / 1440 | None detected |
| portal-login | 360 / 390 / 430 / 768 / 1440 | None detected |
| portal-dashboard | 360 / 390 / 430 / 768 / 1440 | None detected |
| password-email | 360 / 390 / 430 / 768 / 1440 | None detected |
| password-reset | 360 / 390 / 430 / 768 / 1440 | None detected |
| status-maintenance | 360 / 390 / 430 / 768 / 1440 | None detected |
| status-domain | 360 / 390 / 430 / 768 / 1440 | None detected |
| status-tenant | 360 / 390 / 430 / 768 / 1440 | None detected |
| status-demo | 360 / 390 / 430 / 768 / 1440 | None detected |

## Source area: Abutments

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Abutments/Resources/views/abutments/abutmentsDelivery.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Abutments/Resources/views/abutments/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Abutments/Resources/views/abutments/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Abutments/Resources/views/abutments/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Accountant

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Accountant/Resources/views/accountant/deliveryCases-accountant.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Admin

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Admin/Resources/views/admin/intel_dashboard.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Admin/Resources/views/admin/intel_dashboard2.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Admin/Resources/views/admin/mobile-access-stats.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |

## Source area: Authentication

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/auth/login.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/auth/passwords/confirm.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/auth/passwords/email.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/auth/passwords/reset.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/auth/platform-login.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/auth/register.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/auth/verify.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Cases

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Cases/Resources/views/cases/admin-dashboardv2.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Cases/Resources/views/cases/create.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Cases/Resources/views/cases/dashboards-partials/active-table.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/dashboards-partials/js-scripts.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/dashboards-partials/tabs.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/dashboards-partials/waiting-table.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/edit-case.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Cases/Resources/views/cases/index.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Cases/Resources/views/cases/invoice.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `app/Modules/Cases/Resources/views/cases/partials/case-printing.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/partials/operations-view-toggle.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Cases/Resources/views/cases/partials/production-control-case-card.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/partials/production-control-details.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/production-control-v2.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/rejected-cases.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Cases/Resources/views/cases/teeth.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Cases/Resources/views/cases/view-edit-case.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Cases/Resources/views/cases/viewOnly.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |

## Source area: Clients

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Clients/Resources/views/clients/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Clients/Resources/views/clients/index.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `app/Modules/Clients/Resources/views/clients/invoice.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Clients/Resources/views/clients/statement.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `app/Modules/Clients/Resources/views/clients/view-edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Delivery

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Delivery/Resources/views/delivery/delivery-schedule.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Delivery/Resources/views/delivery/driver-dashboard.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Delivery/Resources/views/delivery/my-collections.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Delivery/Resources/views/delivery/receive-payment.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Delivery/Resources/views/delivery/view-voucher.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |

## Source area: Devices

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Devices/Resources/views/devices/create.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Devices/Resources/views/devices/edit.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Devices/Resources/views/devices/edit2.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Devices/Resources/views/devices/index.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Documentation

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Documentation/Resources/views/documentation/features.blade.php` | Document output; independent PDF styling | Shared theme / no extracted feature block |

## Source area: Failures

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Failures/Resources/views/failures/causes/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Failures/Resources/views/failures/causes/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Failures/Resources/views/failures/causes/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Failures/Resources/views/failures/modify-case.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Failures/Resources/views/failures/redo-case.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Failures/Resources/views/failures/reject-case.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `app/Modules/Failures/Resources/views/failures/repeat-case.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |

## Source area: Implants

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Implants/Resources/views/implants/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Implants/Resources/views/implants/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Implants/Resources/views/implants/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: JobTypes

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/JobTypes/Resources/views/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/JobTypes/Resources/views/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/JobTypes/Resources/views/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Labs

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Labs/Resources/views/labs/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Labs/Resources/views/labs/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Labs/Resources/views/labs/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Materials

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Materials/Resources/views/_form-script.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Materials/Resources/views/_form-styles.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `app/Modules/Materials/Resources/views/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Materials/Resources/views/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Materials/Resources/views/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Media

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Media/Resources/views/media/create.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Media/Resources/views/media/index.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Older shared layouts

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/layout/mainlayout.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layout/mainlayout_blank.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layout/mainlayoutNoCSS.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layout/partials/footer-scripts.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layout/partials/footer.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layout/partials/head.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/layout/partials/header.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layout/partials/nav.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layout/partials/sigmaSidebar.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Pages

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Pages/Resources/views/pages/icons.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/map.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/maps.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/notifications.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/rtl.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/table_list.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/tables.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/typography.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Pages/Resources/views/pages/upgrade.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Platform administration

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/system/databases/index.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/system/tenants/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/system/tenants/index.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/system/tenants/logo.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/system/tenants/show.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Portal

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Portal/Resources/views/portal/dashboard.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Portal/Resources/views/portal/login.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Profile

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Profile/Resources/views/profile/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Reports

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Reports/Resources/views/reports/case-materials-report.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Reports/Resources/views/reports/implants.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Reports/Resources/views/reports/jobTypes.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Reports/Resources/views/reports/numOfUnits.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Reports/Resources/views/reports/partials/report-header.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Reports/Resources/views/reports/partials/report-range.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Reports/Resources/views/reports/partials/report-section-heading.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Reports/Resources/views/reports/partials/report-ui.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Reports/Resources/views/reports/QC.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `app/Modules/Reports/Resources/views/reports/repeats.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |

## Source area: Root screens

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/admin-dashboardv2.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/alerts/error_self_update.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/alerts/errors.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/alerts/feedback.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/alerts/migrations_check.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/alerts/success.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/blank.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/dashboard.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |
| `resources/views/dashboards-partials/active-table.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/dashboards-partials/js-scripts.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/dashboards-partials/tabs.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/dashboards-partials/waiting-table.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/edit-case.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/home.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/original dashboard backup copy.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/rejected-cases.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/sysconfig.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/teeth.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/test.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/test2.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/viewOnly.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/welcome.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Shared components

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/components/active-2steps.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/active-box-inline.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/active-cases-dialog.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/adminhth/dashboard.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/adminhth/intel_dashboard.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/adminhth/intel_dashboard2.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/adminhth/mobile-access-stats.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/blackbox-dialog.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/devices-block.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/expandable-build-tile.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/i18n-assets.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/components/language-switcher.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/page-header.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/partiels/caseActionsModal.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/partiels/caseSlidePanel.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/partiels/expandable-build-tile.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/partiels/operationsCaseSlidePanel.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/partiels/weather-widget.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/processing-overlay.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/components/sintering-cases-list.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/user-image-picker.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/waiting-3dprinting-dialog.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/waiting-delivery-dialog.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/waiting-dialog.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/components/waiting-employee-dialog.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Shared feature templates

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/generic/create-invoice.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `resources/views/generic/defaultScreen.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/generic/emp-cases-v2.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/generic/emp-cases.blade.php` | Source-referenced candidate | `resources/css/solent/workflows.css` |
| `resources/views/generic/employee-production-board-v2/_board.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/generic/employee-production-board-v2/_case-card.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/generic/employee-production-board-v2/_sheet-content.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/generic/employee-production-board-v2/_sheet.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/generic/invoice-view.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `resources/views/generic/invoices-list.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `resources/views/generic/oops.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/generic/payment-invoice.blade.php` | Source-referenced candidate | `resources/css/solent/finance.css` |
| `resources/views/generic/payments-list.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/generic/screen.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/generic/screenFourBoxes1Column.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/generic/screenThreeColumns.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |

## Source area: Shared layouts

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/layouts/app.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `resources/views/layouts/footer.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/leftsidebar.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/navbar.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/navs/auth.blade.php` | Inactive old navbar branch | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/navs/auth2.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/navs/authBackup.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/navs/guest.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/partials/sidebar-icon.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/navbars/quicknav.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/portal.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/layouts/print.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Shared partials

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/partials/jordan-dashboard-map.blade.php` | Source-referenced candidate | `resources/css/solent/reports.css` |

## Source area: Status and recovery

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `resources/views/errors/domain-selection.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/errors/generic.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `resources/views/errors/generic_rename_me.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/errors/maintenance.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/errors/tenant-demo-unavailable.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `resources/views/errors/tenant-status.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |

## Source area: Tags

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Tags/Resources/views/tags/create.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `app/Modules/Tags/Resources/views/tags/edit.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `app/Modules/Tags/Resources/views/tags/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Source area: Users

| Template | Source reachability | Feature CSS owner |
| --- | --- | --- |
| `app/Modules/Users/Resources/views/users/_access-script.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Users/Resources/views/users/_form-styles.blade.php` | Source-referenced candidate | `resources/css/solent/management.css` |
| `app/Modules/Users/Resources/views/users/_permissions-box.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Users/Resources/views/users/compnants.blade.php` | Unreferenced / legacy candidate | Shared theme / no extracted feature block |
| `app/Modules/Users/Resources/views/users/create.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Users/Resources/views/users/edit.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |
| `app/Modules/Users/Resources/views/users/index.blade.php` | Source-referenced candidate | Shared theme / no extracted feature block |

## Installed application routes

Route presence alone does not demonstrate current UI reachability. Guard/role checks, data-dependent redirects, inaccessible IDs and mutation endpoints are preserved in this snapshot. Framework/debug routes are omitted below.

| Method | URI | Name | Handler | Middleware |
| --- | --- | --- | --- | --- |
| `GET\|HEAD` | `/` | `` | `Closure` | `web` |
| `GET\|HEAD` | `3d-printing/{id}` | `Print3D-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\Print3DMiddleware` |
| `GET\|HEAD` | `Delivery/{id}` | `Delivery-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\DeliveryMiddleware` |
| `POST` | `Job-type/edit-post` | `edit-job-type` | `App\Modules\JobTypes\Http\Controllers\JobTypeController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `Job-type/edit-view/{id}` | `edit-job-type-view` | `App\Modules\JobTypes\Http\Controllers\JobTypeController@returnUpdate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `Job-type/index` | `job-type-index` | `App\Modules\JobTypes\Http\Controllers\JobTypeController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `Job-type/new-post` | `new-job-type` | `App\Modules\JobTypes\Http\Controllers\JobTypeController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `Job-type/new-view` | `new-job-type-view` | `App\Modules\JobTypes\Http\Controllers\JobTypeController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `Pressing/{id}` | `PressFurnace-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PressFurnaceMiddleware` |
| `GET\|HEAD` | `QC/send-to-delivery` | `assign-to-delivery-person` | `App\Modules\Cases\Http\Controllers\CaseController@assignToDelivery` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `QC/{id}` | `QC-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\QCMiddleware` |
| `GET\|HEAD` | `Sintering/{id}` | `SinterFurnace-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\SinterFurnaceMiddleware` |
| `GET\|HEAD` | `accountant/receivable-payments` | `receivable-payments-index` | `App\Modules\Accountant\Http\Controllers\AccountantController@receivablePayments` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReceivePaymentsMiddleware` |
| `GET\|HEAD` | `accountant/receive-payment/{id}` | `receive-payment` | `App\Modules\Accountant\Http\Controllers\AccountantController@receivePayment` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReceivePaymentsMiddleware` |
| `POST` | `activate-3d-builds` | `activate-3d-builds` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@activate3DBuilds` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `activate-multiple-cases` | `activate-multiple-cases` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@activateMultipleCases` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `admin/t-env/sendcase` | `create-and-send-case-to` | `App\Modules\Testing\Http\Controllers\TestingController@createAndSendCaseTo` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `api/QC-report` | `` | `App\Modules\Api\Http\Controllers\ApiController@QCReport` | `api` |
| `POST` | `api/check-if-phone-exists` | `` | `App\Modules\Api\Http\Controllers\ApiController@checkPhoneNumber` | `api` |
| `POST` | `api/client-info` | `` | `App\Modules\Api\Http\Controllers\ApiController@clientInfo` | `api` |
| `GET\|HEAD` | `api/doctor-cases/{id}` | `` | `App\Modules\Api\Http\Controllers\ApiController@getDoctorCases` | `api, web` |
| `POST` | `api/get-completed-cases` | `` | `App\Modules\Api\Http\Controllers\ApiController@getCompletedCases` | `api` |
| `POST` | `api/get-current-balance` | `` | `App\Modules\Api\Http\Controllers\ApiController@getCurrentBalance` | `api` |
| `POST` | `api/get-employees` | `` | `App\Modules\Api\Http\Controllers\ApiController@getEmployees` | `api` |
| `POST` | `api/get-gallery-items` | `` | `App\Modules\Api\Http\Controllers\ApiController@getGalleryItems` | `api` |
| `POST` | `api/get-in-progress-cases` | `` | `App\Modules\Api\Http\Controllers\ApiController@getInProgressCases` | `api` |
| `POST` | `api/get-jobs` | `` | `App\Modules\Api\Http\Controllers\ApiController@getJobs` | `api` |
| `POST` | `api/implants-report` | `` | `App\Modules\Api\Http\Controllers\ApiController@implantsReport` | `api` |
| `POST` | `api/job-types-report` | `` | `App\Modules\Api\Http\Controllers\ApiController@jobTypesReport` | `api` |
| `POST` | `api/login` | `` | `App\Modules\Api\Http\Controllers\ApiController@login` | `api` |
| `POST` | `api/num-of-units-report` | `` | `App\Modules\Api\Http\Controllers\ApiController@unitsCountReport` | `api` |
| `POST` | `api/opening-balance` | `` | `App\Modules\Api\Http\Controllers\ApiController@openingBalance` | `api` |
| `POST` | `api/register-login-time` | `` | `App\Modules\Api\Http\Controllers\ApiController@logSignin` | `api` |
| `POST` | `api/remove-token` | `` | `App\Modules\Api\Http\Controllers\ApiController@removeNotificationToken` | `api` |
| `POST` | `api/set-notification-token` | `` | `App\Modules\Api\Http\Controllers\ApiController@setNotificationToken` | `api` |
| `POST` | `api/statement` | `` | `App\Modules\Api\Http\Controllers\ApiController@statementOfAccount` | `api` |
| `GET\|HEAD` | `api/test` | `` | `Closure` | `api` |
| `GET\|HEAD` | `api/user` | `` | `Closure` | `api, App\Http\Middleware\Authenticate:sanctum` |
| `GET\|HEAD` | `api/{fallbackPlaceholder}` | `` | `Closure` | `api` |
| `GET\|HEAD` | `assign-and-finish-case/{caseId}/{stage}` | `assign-and-finish` | `App\Modules\Cases\Http\Controllers\CaseController@assignAndFinish` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `assign-case/{caseId}/{stage}` | `assign-to-me` | `App\Modules\Cases\Http\Controllers\CaseController@assignToMe` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `assign-deliveries` | `assign-multiple-deliveries` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@assignCasesToDelivery` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `assign-employees` | `assign-multiple-employees` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@assignCasesToEmployee` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `assign-to-stage-employee` | `assign-to-stage-employee` | `App\Modules\Cases\Http\Controllers\CaseController@assignToStageEmployee` | `web, App\Http\Middleware\Authenticate` |
| `DELETE` | `attachment/delete/{id}` | `delete-attachment` | `App\Modules\Cases\Http\Controllers\CaseController@deleteAttachment` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\EditCasesMiddleware` |
| `POST` | `bulk-assign-printing` | `bulk-assign-printing` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@bulkAssignPrinting` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `bulk-complete-printing` | `bulk-complete-printing` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@bulkCompletePrinting` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `case/delete{id}` | `delete-case` | `App\Modules\Cases\Http\Controllers\CaseController@deleteCase` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `case/edit` | `edit-case` | `App\Modules\Cases\Http\Controllers\CaseController@edit` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\EditCasesMiddleware` |
| `POST` | `case/milled-externally` | `externally-milled` | `App\Modules\Cases\Http\Controllers\CaseController@externallyMilled` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\MillerMiddleware` |
| `POST` | `case/note` | `new-note` | `App\Modules\Cases\Http\Controllers\CaseController@addNote` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `case/view-for-editing/{id}` | `edit-case-view` | `App\Modules\Cases\Http\Controllers\CaseController@returnEdit` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\EditCasesMiddleware` |
| `GET\|HEAD` | `case/{id}/print-invoice` | `print-invoice` | `App\Modules\Cases\Http\Controllers\CaseController@printInvoice` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `cases` | `cases-index` | `App\Modules\Cases\Http\Controllers\CaseController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewCasesListMiddleware` |
| `GET\|HEAD` | `cases-monitor` | `view-cases-monitor` | `App\Modules\Cases\Http\Controllers\CaseController@viewSingleScreen` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewCasesMonitorMiddleware` |
| `GET\|HEAD` | `cases/lock/{id}` | `lock-case` | `App\Modules\Cases\Http\Controllers\CaseController@lockCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\LockUnlockCasesMiddleware` |
| `POST` | `cases/modify` | `modify-case` | `App\Modules\Failures\Http\Controllers\FailuresController@modifyCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ModifyCaseMiddleware` |
| `GET\|HEAD` | `cases/modify/{id}` | `modify-case-view` | `App\Modules\Failures\Http\Controllers\FailuresController@modifyView` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ModifyCaseMiddleware` |
| `POST` | `cases/redo` | `redo-case` | `App\Modules\Failures\Http\Controllers\FailuresController@redoCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RedoCaseMiddleware` |
| `GET\|HEAD` | `cases/redo/{id}` | `redo-case-view` | `App\Modules\Failures\Http\Controllers\FailuresController@redoView` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RedoCaseMiddleware` |
| `POST` | `cases/reject` | `reject-case` | `App\Modules\Failures\Http\Controllers\FailuresController@rejectCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RejectCaseMiddleware` |
| `GET\|HEAD` | `cases/reject/{id}` | `reject-case-view` | `App\Modules\Failures\Http\Controllers\FailuresController@rejectionView` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RejectCaseMiddleware` |
| `GET\|HEAD` | `cases/rejected-cases` | `rejected-cases` | `App\Modules\Cases\Http\Controllers\CaseController@rejectedCases` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RejectedCasesMiddleware` |
| `POST` | `cases/repeat` | `repeat-case` | `App\Modules\Failures\Http\Controllers\FailuresController@repeatCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RepeatCaseMiddleware` |
| `GET\|HEAD` | `cases/repeat/{id}` | `repeat-case-view` | `App\Modules\Failures\Http\Controllers\FailuresController@repeatView` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\RepeatCaseMiddleware` |
| `GET\|HEAD` | `cases/trashed-cases` | `deleted-cases` | `App\Modules\Cases\Http\Controllers\CaseController@deletedCases` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `cases/trashed-cases/restore/{id}` | `restore-case` | `App\Modules\Cases\Http\Controllers\CaseController@restoreDeletedCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `cases/unlock/{id}` | `unlock-case` | `App\Modules\Cases\Http\Controllers\CaseController@unlockCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\LockUnlockCasesMiddleware` |
| `POST` | `clients/delete` | `client-delete` | `App\Modules\Clients\Http\Controllers\ClientsController@delete` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `clients/disable` | `client-disable` | `App\Modules\Clients\Http\Controllers\ClientsController@disable` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `clients/enable` | `client-enable` | `App\Modules\Clients\Http\Controllers\ClientsController@enable` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `clients/payment-invoice/{id}` | `client-payment-invoice` | `App\Modules\Clients\Http\Controllers\ClientsController@paymentInvoice` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `POST` | `clients/set-opening-balance` | `clients.set-opening-balance` | `App\Modules\Clients\Http\Controllers\ClientsController@setOpeningBalance` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `GET\|HEAD` | `clients/statement/{id?}` | `client-statement-admin` | `App\Modules\Clients\Http\Controllers\ClientsController@statementOfAccount` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `GET\|HEAD` | `clients/toggle-active/{id}` | `toggle-client-active` | `App\Modules\Clients\Http\Controllers\ClientsController@toggleActive` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `clients/update-opening-balance` | `clients.update-opening-balance` | `App\Modules\Clients\Http\Controllers\ClientsController@updateOpeningBalance` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `GET\|HEAD` | `complete-by-admin/{id}/{stage}` | `complete-by-admin` | `App\Modules\Cases\Http\Controllers\CaseController@completeByAdmin` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `create-invoice` | `create-invoice` | `App\Modules\Cases\Http\Controllers\CaseController@createInvoice` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `createDummyCase/{id?}/{amount?}` | `createDummyCase` | `App\Modules\Cases\Http\Controllers\CaseController@createDummyCase` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `delivery-schedule` | `delivery-schedule` | `App\Modules\Cases\Http\Controllers\CaseController@deliverySchedule` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDeliveryScheduleMiddleware` |
| `POST` | `delivery-schedule/update-date` | `edit-delivery-date` | `App\Modules\Cases\Http\Controllers\CaseController@updateDeliveryDate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDeliveryScheduleMiddleware` |
| `GET\|HEAD` | `delivery/accept/{id}` | `delivery-accept` | `App\Modules\Cases\Http\Controllers\CaseController@acceptCaseByDelivery` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\DeliveryMiddleware` |
| `POST` | `demo-data` | `tenant-demo.update` | `App\Http\Controllers\TenantDemoController@update` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `dentist/cases` | `dentist-cases` | `App\Modules\Clients\Http\Controllers\ClientsController@doctorCases` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `dentist/invoices` | `dentist-invoices` | `App\Modules\Clients\Http\Controllers\ClientsController@doctorInvoices` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `dentist/payments` | `dentist-payments` | `App\Modules\Clients\Http\Controllers\ClientsController@doctorPayments` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `dentists/account-discount` | `account-discount` | `App\Modules\Clients\Http\Controllers\ClientsController@accountDiscount` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `dentists/delete/{id}` | `soft-delete-client` | `App\Modules\Clients\Http\Controllers\ClientsController@softDelete` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `dentists/new` | `new-dentist-view` | `App\Modules\Clients\Http\Controllers\ClientsController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `dentists/new-post` | `new-dentist` | `App\Modules\Clients\Http\Controllers\ClientsController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `design/{id}` | `designer-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\DesignerMiddleware` |
| `POST` | `detect-new-job-stage` | `detect-newJob-stage` | `App\Modules\Cases\Http\Controllers\CaseController@detectNewJobStage` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `doctors/edit` | `client-update` | `App\Modules\Clients\Http\Controllers\ClientsController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `GET\|HEAD` | `doctors/edit/{id}` | `client-view-edit` | `App\Modules\Clients\Http\Controllers\ClientsController@view` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `GET\|HEAD` | `doctors/index` | `clients-index` | `App\Modules\Clients\Http\Controllers\ClientsController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewDoctorsMiddleware` |
| `POST` | `doctors/new-payment` | `new-payment` | `App\Modules\Clients\Http\Controllers\ClientsController@newPayment` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `documentation/features` | `documentation.features` | `App\Modules\Documentation\Http\Controllers\DocumentationController@generatePDF` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `employee-production-board/cases/{caseId}/stages/{stage}/complete` | `employee-production-board-v2.complete` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@complete` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `employee-production-board/cases/{caseId}/stages/{stage}/details` | `employee-production-board-v2.details` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@details` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `employee-production-board/cases/{caseId}/stages/{stage}/notes` | `employee-production-board-v2.notes.store` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@addNote` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `employee-production-board/cases/{caseId}/stages/{stage}/start` | `employee-production-board-v2.start` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@start` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `f-cause/edit-post` | `edit-f-cause` | `App\Modules\Failures\Http\Controllers\FailCausesController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `f-cause/edit-view/{id}` | `edit-f-cause-view` | `App\Modules\Failures\Http\Controllers\FailCausesController@returnUpdate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `f-cause/index` | `f-causes-index` | `App\Modules\Failures\Http\Controllers\FailCausesController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `f-cause/new-post` | `new-f-cause` | `App\Modules\Failures\Http\Controllers\FailCausesController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `f-cause/new-view` | `new-f-cause-view` | `App\Modules\Failures\Http\Controllers\FailCausesController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `finish-3d-builds` | `finish-3d-builds` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@finish3DBuilds` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `finish-case-completely/{caseId}` | `finish-case-completely` | `App\Modules\Cases\Http\Controllers\CaseController@finishCaseCompletely` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `finish-case/{caseId}` | `delivered-in-box` | `App\Modules\Cases\Http\Controllers\CaseController@deliveredInBox` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `finish-case/{caseId}/{stage}` | `finish-case` | `App\Modules\Cases\Http\Controllers\CaseController@finishCaseStage` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `finish-multiple-cases` | `finish-multiple-cases` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@finishMultipleCases` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `finishing/{id}` | `Finishing-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\FinishingMiddleware` |
| `GET\|HEAD` | `home` | `` | `Closure` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `home` | `homeScreen` | `App\Modules\Reports\Http\Controllers\ReportsController@homeScreen` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `implants/edit-post` | `edit-implant` | `App\Modules\Implants\Http\Controllers\ImplantsController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `implants/edit-view/{id}` | `edit-implant-view` | `App\Modules\Implants\Http\Controllers\ImplantsController@returnUpdate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `implants/index` | `implants-index` | `App\Modules\Implants\Http\Controllers\ImplantsController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `implants/new-post` | `new-implant` | `App\Modules\Implants\Http\Controllers\ImplantsController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `implants/new-view` | `new-implant-view` | `App\Modules\Implants\Http\Controllers\ImplantsController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `intel-dashboard` | `intel-dashboard` | `App\Modules\Admin\Http\Controllers\AdminController@intelDashboard` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `invoice/{id}` | `view-invoice` | `App\Modules\Cases\Http\Controllers\CaseController@viewInvoice` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewInvoicesListMiddleware` |
| `GET\|HEAD` | `invoices` | `invoices-index` | `App\Modules\Cases\Http\Controllers\CaseController@invoicesList` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewInvoicesListMiddleware` |
| `GET\|HEAD` | `jwt` | `generate-jwt` | `App\Modules\Cases\Http\Controllers\CaseController@generateJWT` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `lab-workflow` | `admin-dashboard` | `Closure` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `login` | `login` | `App\Http\Controllers\Auth\LoginController@showLoginForm` | `web, App\Http\Middleware\RedirectIfAuthenticated` |
| `POST` | `login` | `` | `App\Http\Controllers\Auth\LoginController@login` | `web, App\Http\Middleware\RedirectIfAuthenticated` |
| `GET\|HEAD` | `login-attempt` | `login-attempt` | `App\Http\Controllers\Auth\LoginController@authenticate` | `web, App\Http\Middleware\RedirectIfAuthenticated` |
| `POST` | `logout` | `logout` | `App\Http\Controllers\Auth\LoginController@logout` | `web` |
| `GET\|HEAD` | `main-dashboard` | `home` | `App\Modules\Reports\Http\Controllers\ReportsController@adminHomeScreen` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\MainDashboardMiddleware` |
| `POST` | `material/edit` | `edit-material` | `App\Modules\Materials\Http\Controllers\MaterialController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `material/edit/{id}` | `edit-material-view` | `App\Modules\Materials\Http\Controllers\MaterialController@returnUpdate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `material/new` | `material-add-post` | `App\Modules\Materials\Http\Controllers\MaterialController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `material/new-view` | `material-add` | `App\Modules\Materials\Http\Controllers\MaterialController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `materials` | `material-index` | `App\Modules\Materials\Http\Controllers\MaterialController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `materials/delete` | `material-delete` | `App\Modules\Materials\Http\Controllers\MaterialController@delete` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `materials/disable` | `material-disable` | `App\Modules\Materials\Http\Controllers\MaterialController@disable` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `materials/enable` | `material-enable` | `App\Modules\Materials\Http\Controllers\MaterialController@enable` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `milling/{id}` | `Miller-cases-list` | `App\Modules\Cases\Http\Controllers\EmployeeProductionBoardController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\MillerMiddleware` |
| `GET\|HEAD` | `mobile-access-stats` | `mobile-stats-configs` | `App\Modules\Admin\Http\Controllers\AdminController@mobileAccessStats` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `new-case` | `new-case-view` | `App\Modules\Cases\Http\Controllers\CaseController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\CreateCaseMiddleware` |
| `POST` | `new-case-post` | `new-case-post` | `App\Modules\Cases\Http\Controllers\CaseController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\CreateCaseMiddleware` |
| `GET\|HEAD` | `oops` | `oops-screen` | `App\Modules\System\Http\Controllers\SystemController@oopsScreen` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `operations-dashboard` | `admin-dashboard-v2` | `App\Modules\Cases\Http\Controllers\CaseController@adminDashboard_v2` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `operations-dashboard/cases/{caseId}/stages/{stage}/notes` | `production-control.notes.store` | `App\Modules\Cases\Http\Controllers\CaseController@addProductionControlNote` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `password/confirm` | `password.confirm` | `App\Http\Controllers\Auth\ConfirmPasswordController@showConfirmForm` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `password/confirm` | `` | `App\Http\Controllers\Auth\ConfirmPasswordController@confirm` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `password/email` | `password.email` | `App\Http\Controllers\Auth\ForgotPasswordController@sendResetLinkEmail` | `web` |
| `GET\|HEAD` | `password/reset` | `password.request` | `App\Http\Controllers\Auth\ForgotPasswordController@showLinkRequestForm` | `web` |
| `POST` | `password/reset` | `password.update` | `App\Http\Controllers\Auth\ResetPasswordController@reset` | `web` |
| `GET\|HEAD` | `password/reset/{token}` | `password.reset` | `App\Http\Controllers\Auth\ResetPasswordController@showResetForm` | `web` |
| `GET\|HEAD` | `payments-with-collectors` | `payments-with-collectors` | `App\Modules\Accountant\Http\Controllers\AccountantController@paymentsWithCollectors` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `payments/delete{id}` | `delete-payment` | `App\Modules\Clients\Http\Controllers\ClientsController@deletePayment` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `payments/index` | `payments-index` | `App\Modules\Clients\Http\Controllers\ClientsController@paymentsIndex` | `web, App\Http\Middleware\ViewPaymentsMiddleware` |
| `GET\|HEAD` | `portal/dashboard` | `portal.dashboard` | `App\Modules\Portal\Http\Controllers\PortalController@dashboard` | `web, App\Http\Middleware\AuthenticateClient` |
| `GET\|HEAD` | `portal/login` | `portal.login` | `App\Modules\Portal\Http\Controllers\PortalController@showLoginForm` | `web` |
| `POST` | `portal/login` | `portal.` | `App\Modules\Portal\Http\Controllers\PortalController@login` | `web` |
| `POST` | `portal/logout` | `portal.logout` | `App\Modules\Portal\Http\Controllers\PortalController@logout` | `web` |
| `GET\|HEAD` | `quick-access-ds` | `quick-access-ds` | `App\Modules\Clients\Http\Controllers\ClientsController@quickAccessDS` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `reports/QC` | `QC-report` | `App\Modules\Reports\Http\Controllers\ReportsController@QCReport` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReportsMiddleware` |
| `GET\|HEAD` | `reports/implants` | `implants-report` | `App\Modules\Reports\Http\Controllers\ReportsController@implantsReport` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReportsMiddleware` |
| `GET\|HEAD` | `reports/job-types` | `job-types-report` | `App\Modules\Reports\Http\Controllers\ReportsController@jobTypeReport` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReportsMiddleware` |
| `GET\|HEAD` | `reports/material` | `materials-report` | `App\Modules\Reports\Http\Controllers\ReportsController@materialReport` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReportsMiddleware` |
| `GET\|HEAD` | `reports/num-of-units` | `num-of-units-report` | `App\Modules\Reports\Http\Controllers\ReportsController@numOfUnitsReport` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReportsMiddleware` |
| `GET\|HEAD` | `reports/repeats` | `repeats-report` | `App\Modules\Reports\Http\Controllers\ReportsController@repeatsReport` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ReportsMiddleware` |
| `GET\|HEAD` | `reset-case/{id}/{stage}` | `reset-to-waiting` | `App\Modules\Cases\Http\Controllers\CaseController@resetCaseToWaiting` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `se` | `switch_env` | `App\Modules\Config\Http\Controllers\ConfigController@switchEnvironment` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `search` | `global-search` | `App\Modules\Cases\Http\Controllers\CaseController@globalSearch` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `send-notification` | `new-notification` | `App\Modules\Cases\Http\Controllers\CaseController@sendNotification` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `send-to-delivery` | `send-case-to-delivery` | `App\Modules\Cases\Http\Controllers\CaseController@sendCaseToDelivery` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `sent-test-notification` | `test-notificaion` | `App\Modules\Cases\Http\Controllers\CaseController@testNotification` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `set-cases-on-printer` | `set-cases-on-printer` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@setJobsOnDevice` | `web, App\Http\Middleware\Authenticate` |
| `POST` | `set-multiple-cases` | `set-multiple-cases` | `App\Modules\Cases\Http\Controllers\OperationsUpgrade@setOnDevice` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `sys/config` | `sys-config` | `App\Modules\Config\Http\Controllers\ConfigController@viewSystemConfig` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `sys/config/update` | `update-sys-config` | `App\Modules\Config\Http\Controllers\ConfigController@updateSystemConfig` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `system/databases` | `system.databases.index` | `App\Modules\System\Http\Controllers\DatabaseController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `GET\|HEAD` | `system/switch_env` | `switch-env` | `App\Modules\System\Http\Controllers\SystemController@switchEnvironment` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `system/tenants` | `system.tenants.index` | `App\Modules\System\Http\Controllers\TenantController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `POST` | `system/tenants` | `system.tenants.store` | `App\Modules\System\Http\Controllers\TenantController@store` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `GET\|HEAD` | `system/tenants/create` | `system.tenants.create` | `App\Modules\System\Http\Controllers\TenantController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `GET\|HEAD` | `system/tenants/{tenant}` | `system.tenants.show` | `App\Modules\System\Http\Controllers\TenantController@show` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `POST` | `system/tenants/{tenant}/disable` | `system.tenants.disable` | `App\Modules\System\Http\Controllers\TenantController@disable` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `POST` | `system/tenants/{tenant}/enable` | `system.tenants.enable` | `App\Modules\System\Http\Controllers\TenantController@enable` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `GET\|HEAD` | `system/tenants/{tenant}/logo` | `system.tenants.logo.edit` | `App\Modules\System\Http\Controllers\TenantController@editLogo` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `PUT` | `system/tenants/{tenant}/logo` | `system.tenants.logo.update` | `App\Modules\System\Http\Controllers\TenantController@updateLogo` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\PlatformAdminMiddleware` |
| `GET\|HEAD` | `t-p` | `teeth-selecion-popup` | `Illuminate\Routing\ViewController` | `web` |
| `POST` | `tags/edit-post` | `edit-tag` | `App\Modules\Tags\Http\Controllers\TagsController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `tags/edit-view/{id}` | `edit-tag-view` | `App\Modules\Tags\Http\Controllers\TagsController@returnUpdate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `tags/index` | `tags-index` | `App\Modules\Tags\Http\Controllers\TagsController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `tags/new-post` | `new-tag` | `App\Modules\Tags\Http\Controllers\TagsController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `tags/new-view` | `new-tag-view` | `App\Modules\Tags\Http\Controllers\TagsController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `testme` | `` | `Closure` | `web` |
| `GET\|HEAD` | `tf/{x?}` | `test-notification-by-type` | `App\Modules\Cases\Http\Controllers\CaseController@testNotification` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `users/delete/{id}` | `soft-delete-user` | `App\Modules\Users\Http\Controllers\UserController@softDelete` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `users/edit` | `edit-user` | `App\Modules\Users\Http\Controllers\UserController@update` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `users/edit/{id}` | `edit-user-view` | `App\Modules\Users\Http\Controllers\UserController@edit` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `users/index` | `users-index` | `App\Modules\Users\Http\Controllers\UserController@index` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `users/new` | `new-user-view` | `App\Modules\Users\Http\Controllers\UserController@returnCreate` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `POST` | `users/new-post` | `new-user` | `App\Modules\Users\Http\Controllers\UserController@create` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\AdminMiddleware` |
| `GET\|HEAD` | `view-case/{id}/{stage?}` | `view-case` | `App\Modules\Cases\Http\Controllers\CaseController@view` | `web, App\Http\Middleware\Authenticate` |
| `GET\|HEAD` | `voucher/view/case/{id}` | `view-voucher` | `App\Modules\Cases\Http\Controllers\CaseController@viewVoucher` | `web, App\Http\Middleware\Authenticate, App\Http\Middleware\ViewVouchersMiddleware` |
| `GET\|HEAD` | `welcome-screen` | `blank-page` | `App\Modules\Reports\Http\Controllers\ReportsController@blankPage` | `web` |
| `GET\|HEAD` | `{fallbackPlaceholder}` | `` | `Closure` | `web` |

## Explicit limits

- No installed /profile route; the corresponding template was not counted as an authenticated screen.
- Existing administrator credentials were used for main-screen browser checks. Separate client, platform and driver guard sessions were not supplied.
- Empty datasets and zero dashboard values provide layout evidence, not proof of report totals or workflow calculations.
- User edit used existing ID 53. The financial document used existing invoice 16179; case 15577 has no invoice and redirects.
- Business writes, assignments, financial updates, provisioning and email actions were not submitted.
- See solent-theme-migration.md for test results, compatibility risks and operational sign-off requirements.
