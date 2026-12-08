# Solent integration plan

**Implementation decision.** Deliver Inventory, Accounting and Personnel as independently installable packages inside the existing Solent PHP application. Keep one staff login, one workspace sidebar and one authoritative record for each business transaction. Port the modules to the current host runtime. Upgrading the entire clinical application is a separate project and is not a prerequisite for this release.

**Audit scope.** 8 December 2026. This is a source-based engineering handoff. Live databases, deployed versions and production grants were not inspected. All schema changes, tests and commands below are future implementation work. Sections 1–2 identify existing behavior. Later sections define the target.

## 1. Current state and source of truth

| Ref | Source path | Finding |
|---|---|---|
| Core | `C:/Users/Yazan/Desktop/Projects/Solent/app` at `cf91b7809116645aa816aa96717166b4e1b70075`, including the local working tree | PHP ^8.2, Laravel 8.83.29. Filesystem module discovery, numeric permissions, custom per-domain database resolution, separate staff and dentist guards, landlord administration and isolated demo handling. The sidebar includes direct checks on inventory classes and tables. |
| I | `C:/Users/Yazan/Desktop/Projects/Stock/backend`, plus `C:/Users/Yazan/Desktop/Projects/Stock/integrations/sigma` for recipient acknowledgements | Laravel 12.70.2. Full warehouse operations, receipt batches, movements, immutable corrections, allocation, supplier statements, procurement and exports. Optional separate staff DB. The smaller host implementation in `app/Modules/Stock` already offers materials, receipts, issues and suppliers under permission 134. Both versions store quantities in integer thousandths. |
| A | `github.com/Yazan4m7/LedgerOne/tree/2804441a62449fd85d1cdc3db1888b6bd109f067` | Laravel ^11.0. Company-scoped contacts, ledgers, sales/purchase documents, receipts and supplier payments, allocations, close/reopen, FX, audit and reports. Posted documents and journals use immutability triggers. Live e-invoicing is scaffolding. Use this PHP source. |
| W | `C:/Users/Yazan/Desktop/Projects/payra` | Laravel 12.69.1, Livewire 3.8.6 and tenancy package 3.10.1. Actual tenant routes include recruitment, performance, biometric intake, payroll, contracts, attendance, leave, employee self-service, filings, bank exports and balanced GL export. Own users, central console, notifications and scheduled jobs. |

I, A and W are source-root abbreviations throughout. Runtime keys are `inventory`, `accounting`, `workforce`. Audited route-file SHA-256 prefixes are I `routes/stock.php` = `8b150e354cf4`, A `routes/web.php` = `bb336462d8cc`, W `routes/tenant.php` = `1240f1dd2f0a`. Freeze the complete four source trees and their lockfiles at implementation kickoff. Do not substitute the static accounting prototype, earlier financing branch, or an older HR copy based on its README.

## 2. Conflict and ownership register

| Conflict | Resolution and invariant |
|---|---|
| Three framework generations | Keep the host Composer graph. Port business services to Laravel 8 and PHP 8.2, including property-based model casts, compatible validation and explicit middleware. Convert W Livewire actions to Blade forms/controllers and preserve each method’s validation, scope and transaction. No second Laravel bootstrap, session, tenancy package or Livewire endpoint. |
| PDF, decimals and frontend dependencies | Reuse host Brick Math 0.13.1 with decimal strings. Use one optional, privately scoped mPDF 8.3.1 build for payroll and procurement PDFs; include its required extensions, fonts, license notices and writable per-tenant temp directory in the release check. Keep its vendor graph out of the host autoloader. Rebuild the module UI against the existing Bootstrap 4.6 shell and Solent theme. |
| Classes, route names, layouts, tables | Prefix every new domain table and namespace every controller/view, translation and route descriptor. Exclude donor authentication, framework jobs/cache/session tables, root configuration and global CSS/JS. Host `jobs` denotes clinical jobs. Route-cache and view-cache both work with every package physically absent. |
| Per-company scope vs tenant DB | Solent resolves the workspace and connection. One accounting company per Solent tenant in this release. Preserve its company filter as defense in depth; scope binds from the active workspace, never from a form. Source companies mapped to different labs are imported separately; ambiguous mappings block activation. |
| Staff, employee, client, supplier | Staff credentials belong to Solent. Personnel maintains employment records with optional unique staff links. A dentist has one optional accounting contact linked by host client ID. Multiple roles can belong to one person; customer, supplier and employment transactions retain their respective contexts. Creating an accounting-only contact never creates a clinical client. |
| Clinical invoices and receipts vs accounting documents | Core remains the writer and source of bill/receipt IDs, dates, status and amount for clinical sales. A uses a read adapter and records the journal effect once. A-native nonclinical documents use prefixed tables. Do not copy a clinical payment into a second editable payment. |
| Invoice allocations and discounts | Core `app/client.php::balanceAt` includes applied invoice amounts less account-level payments, with a cutoff. A `app/Services/PaymentService.php` requires allocations. Implement an on-account posting adapter for core receipts, preserve unapplied credit and make later allocation a noncash event. Preserve net invoice discounts; post a later independent allowance only for the incremental difference. |
| Stock purchases vs bills, statements and returns | Warehouse receipt owns physical quantity. Supplier bill owns amount due. A priced receipt that creates an I supplier purchase entry has already recorded the bill event. Link later bill evidence to it. An unpriced receipt only moves inventory. Keep one supplier settlement origin and a read-through statement. Supplier entries remain available with A absent. |
| Employees, collection and payroll | Solent keeps case assignment and collection responsibility. I issues materials against a staff recipient or department. A collector handing cash to the cashier triggers custody transfer only. W posts approved payroll accrual; cash moves only on confirmed payout. Warehouse issues never deduct salary. |
| Medical material types vs warehouse units | Keep core material and job type IDs. Use explicit optional item–material links. One physical disc can serve multiple jobs and multiple builds. No per-crown decrement or assumed yield. See §6. |
| Duplicated screens | Core owns clinical clients, cases, dental billing, production reports, staff access and settings. A owns financial reports and manual accounting entries. I owns procurement and warehouse statements. W owns payroll mapping and personnel operations. Discard donor authentication, operator consoles, duplicated account administration and unimplemented e-invoicing menus. Keep functional standalone workflows available when peers are absent. |
| Demo and mock content | Do not register source starter pages, browser-storage mock data, example dashboards or unfinished integrations. Remove the optional inventory “soon” link on replacing its sidebar slot. Existing unrelated core placeholders are outside scope; introduce no new disabled links. |

## 3. Target architecture

### Package contract

Use `app/Extensions/{Inventory,Accounting,Workforce}/`. Under each root put `manifest.php`, `Routes/{web,api}.php`, `Domain/`, `Http/{Controllers,Requests}/`, `Policies/`, `Adapters/`, `Database/{Migrations,Seeders}/`, `Resources/{views,lang/ar,lang/en,assets}/` and `Tests/`. New packages stay outside the legacy `app/Modules` scanner, which currently creates controller aliases, adds global view locations and registers migration paths at boot.

Discover package descriptors by directory at build time. The manifest declares key, order, schema version, translated sidebar group, menu, action-level features, permissions, routes, policies, migration order, seeders, settings, widgets, assets, search providers, notifications, schedules, exports and optional contract implementations/subscriptions. Validate duplicates, unknown keys, circular prerequisites, verbs, handlers, EN/AR keys and unresolved menu links. The compiled index contains pure metadata. Load business classes lazily after authorization. A fourth package requires its folder and a rebuilt index. Core contains no key switch or import of an optional class.

### Entitlements, routes and execution

1. Use the host's resolved workspace UUID, tenant connection, real/demo context and staff guard. For a single-copy install bind the installation UUID to one configured local database. Read a signed license with subject UUID, allowed modules/features, validity and serial. SaaS operator assigns the license in the landlord scope. An offline copy verifies against the release public key without network access. Tenant admins can choose a subset of licensed features. Physical absence, stale/invalid license, tenant mismatch, off flag, incomplete schema and unknown feature all deny access. New purchases default off until installation succeeds.
2. Effective access = installed AND licensed AND enabled AND schema-ready AND all feature prerequisites enabled AND action granted AND object in allowed scope. Admin can satisfy the grant check only. Every independently callable action, report, export, widget, search provider, notification, scheduled task and integration has its own feature switch; feature state is distinct from user grants. Keep existing core feature flags and permission IDs intact. Tenant and user access revisions invalidate cached decisions immediately.
3. Bootstrap two generic transport routes under `/m/{key}/{path?}` and `/api/m/{key}/{path?}`. Dispatch via a **request-local route collection built only from enabled descriptors**. No tenant feature routes in global caches. Legacy URL patterns are manifest contributions subject to the same matcher. Disable yields 404 before bindings or module-specific queries. Authenticated/grant-denied yields 403. Staff sessions keep CSRF and normal login handling. Device ingestion uses a scoped service identity and token. Resolve only the resource on the active tenant connection. Policy checks apply again in the operation/service and at download time.
4. Use a shared platform metadata snapshot for licensing and access. Zero disabled-module work means zero queries, schema probes, view composers, counters, model binding, subscriptions, jobs or indexing for that business domain. Core authentication and platform entitlement metadata are allowed. Cache keys include workspace, real/demo context, release, revision and user where applicable. Octane/worker state is reset in a finally block. Never mutate a global route collection or cache a tenant model in a singleton.
5. Module commands are dispatched through a neutral command with tenant, feature and actor/service principal. Resolve scheduled tenants from platform metadata. Workers recheck revision and resource authorization at dispatch, execution and delivery. Disable closes admission and waits for active writes using a workspace revision lock before returning success. A previously queued task with an obsolete enablement epoch consumes no domain resources. Re-enable never silently sends old notifications. Signed downloads use the same gate and protected storage. Do not put private exports or documents behind permanent public URLs.
6. First allowed page uses sidebar order after permission filtering. Retain the valid legacy dashboard or operations landing for existing users; otherwise choose the first permitted core page, then module page. Preserve intended URLs only if local, tenant-bound and permitted. A user with zero eligible pages gets a neutral signed-in “No pages assigned” screen with sign-out. Portal and landlord login retain their existing redirects. System routes and module-only access cannot leak patient data through shared search, counts, notifications or deep links.

### Exact host hook allowlist for implementation

| Existing file | One-time reason and scope |
|---|---|
| `app/Providers/ModulesServiceProvider.php` | Register the neutral optional registry, its commands, bindings, view composers and scheduler callback. Existing clinical discovery continues as before. |
| `routes/web.php`, `routes/api.php` | Insert generic gateway transports, admin access editor, local landing and manifest-provided legacy transport definitions before fallback. One URL generator for package links; routes use action whitelists, not arbitrary method dispatch. |
| `app/Http/Kernel.php` | Position generic module/managed-staff boundary after identity and tenant selection and before model binding, for web and API. Deny clinical endpoints to a module-only employee except safe shared account/locale/help/logout routes. For mixed profiles allow only explicit clinical capabilities plus module grants; do not broaden legacy core access for existing staff. |
| `app/Http/Controllers/Auth/LoginController.php`, `app/Http/Middleware/RedirectIfAuthenticated.php` | Call the same landing resolver after existing audit/platform handling. The generic boundary handles bookmarked `/home` for managed profiles. Preserve existing login schema, sessions and password verification. |
| `resources/views/layouts/navbars/leftsidebar.blade.php` | Replace hard-coded optional class references, schema checks and inventory teaser with filtered groups. Brand link uses allowed landing. Keep core labels, order and styles. |
| `resources/views/layouts/app.blade.php` | Route search to authorized scope on module pages; suppress irrelevant legacy shortcut/account links for module-only users; include no-output-by-default widget/notification slots. Preserve core layout and default clinical search. Use `layouts.footer`'s existing JS stack. |
| `app/Modules/Users/Resources/views/users/edit.blade.php` | Admin-only link to a separate generic module access editor. Existing core permission POST, user forms, numeric presets and audit continue unchanged. |
| `database/migrations/2026_12_05_000004_create_stock_tables.php`, `database/migrations/2026_12_08_000001_add_stock_suppliers_and_receipt_references.php` | Extract these **optional** migrations from global discovery. Preserve basenames and applied migration history. Replace runtime dependency on an optional class with frozen historical values in the compatibility package. Keep historical down operations out of production rollback. |
| `app/Modules/Stock/`, `tests/Feature/SolentStockTest.php` | Relocate the existing optional implementation/test into I and preserve its working endpoints in the compatibility adapter. No optional folder with executable routes remains inside the old unconditional scanner. |

Everything else is new package/platform code. No changes to existing clinical tables, records, billing writers, patient search controller, job rows, core role definitions, layouts for dentist/landlord, or base tenant schema dump. For new optional records use extension screens or slots; for example, “Record build material” can select an existing build from Inventory. No extra core job form field is required.

### Integration contracts

New neutral contracts in `app/Support/Extensions/Contracts/`: `StaffDirectory.php`, `CoreBillingReader.php`, `ProductionBuildReader.php`, `SupplierAccountReader.php`, `ApprovedPayrollJournalReader.php`, `FinancialPostingSink.php`, `ModuleBus.php`. Factories take an authorized workspace context. An unregistered/disabled subscriber yields an empty result or no-op before construction. Cross-package use is by capability contract; static-analysis rule forbids importing a sibling package. A disabled target cannot block a local transaction.

| Source | Contract/event and destination |
|---|---|
| Core bill/receipt/discount corrected or deleted | A reads original IDs, amounts, dates including soft-deletes and applied status. Reconcile to one journal effect per observed revision; reverse/replace changed postings. Financial details stay on the A side. |
| Posted supplier purchase, credit, settlement | I emits `supplier.bill.recorded.v1`, `supplier.credit.recorded.v1`, `supplier.payment.recorded.v1`. A resolves linked contact and posts once. An unmatched bill remains in reconciliation; warehouse receiving still succeeds. |
| Approved payroll, confirmed payout | W emits `payroll.run.approved.v1` with balanced GL lines, and separately `payroll.payout.confirmed.v1`. A consumes one per revision. Computing payroll or downloading a bank CSV never posts cash. |
| Material issue, disc use and employee receipt | I records staff or department as recipient via core identity, optional build/jobs and inventory unit ID. W supplies permissible organization labels if active. No automatic salary deduction; case assignment stays in Solent. |

Use a tenant transaction for the source write and its outbox envelope. Include UUID, origin, immutable source ID, revision, type, effective date, decimal amount/currency and correlation ID. Unique consumer receipt and financial posting commit together. Order by source revision, retry transient failures and quarantine mismatches. If the target is off, skip dispatch silently. On activation show a reconciliation preview and import missing history under the chosen cutover rule (§6).

For core, which must keep its existing writers, use a consumer-owned reconciler only while A is active. Poll by overlapping `(updated_at,id)` windows, include soft-deletes, periodically compare every source ID/fingerprint, and keep a complete-scan watermark. Record normalized financial snapshots. Correct final state after bulk updates, same-timestamp writes and backdating. A missing row after a verified full scan goes to review before reversal. This design gives eventual agreement; intermediate edits between snapshots may be unobservable. Never fabricate a historical event sequence.

## 4. Final sidebar and feature catalogue

Keep the existing core sections first. Quick action Create case uses permission 100. Overview retains Home (123) and Operations (106). Workspace retains Cases (103), Monitor (113), Delivery schedule (109) and Clients (107). Management retains production reports (120), invoices (104), payments (121) and existing admin-only user/settings pages. Existing platform and dentist navigation stay separate. Follow with **Inventory / المستودعات**, **Accounting / المحاسبة**, **Personnel & payroll / الموظفون والرواتب**, in that order, beside the core sections in the same sidebar. Display each as one labelled, collapsible group; filter items first and drop empty groups and separators.

Each row specifies a real sidebar destination and its **literal page permission**. For every suffix in the right column, replace the final `.view` with that suffix to obtain an independent feature flag and permission. For example, `inventory.movements.issue` authorizes issuing, and `inventory.movements.export` authorizes exporting. The page grant permits the shell and the appropriate read scope. A write requires its page + action grants. Grant UI proposes required page dependencies, shows the effective set and persists the exact confirmed grants. No implicit grant of write, bulk, admin, export or approval. Drill-downs stay inside their parent item. A report hub exists only if at least one specific report is allowed. Dashboards/widgets never require access to unrelated sibling features.

| Sidebar item | Page permission | Additional independent capabilities |
|---|---|---|
| Overview | `inventory.overview.view` | alerts, dismiss, restore |
| Materials | `inventory.materials.view` | create, edit, batches, batch-edit, colors, sizes, categories, brands |
| Suppliers | `inventory.suppliers.view` | create, edit, statement, opening, payment |
| Warehouses | `inventory.warehouses.view` | create, edit |
| Movements | `inventory.movements.view` | detail, receive, issue, transfer, return, count, dispose, reverse, purchase-return, export |
| Purchase orders | `inventory.orders.view` | create, order, receive, pdf, suggestions, suggestion-action |
| My issued items | `inventory.issues.view` | accept, reject, cancel, confirm-rejection |
| Build materials | `inventory.builds.view` | open, assign, consume, discard |
| Audit | `inventory.audit.view` | — |
| Settings | `inventory.settings.view` | edit, reorder-rules |
| Overview | `accounting.overview.view` | — |
| Chart of accounts | `accounting.accounts.view` | create, edit |
| Contacts & statements | `accounting.contacts.view` | create, edit, link, customer-statement, supplier-statement |
| Journals | `accounting.journals.view` | create, post, reverse |
| Sales & credits | `accounting.sales.view` | create, post, credit |
| Purchases & credits | `accounting.purchases.view` | create, post, credit |
| Receipts & payments | `accounting.payments.view` | receive, pay-supplier, allocate, void |
| Periods & years | `accounting.periods.view` | close, reopen, close-year, reopen-year |
| Currencies | `accounting.fx.view` | rates, revalue |
| Tax codes | `accounting.tax.view` | create, edit |
| Reports | `accounting.reports.view` | trial-balance, general-ledger, profit-loss, balance-sheet, ar-aging, ap-aging, tax-summary |
| Reconciliation | `accounting.reconciliation.view` | preview, accept, retry, billing-import, supplier-posting, payroll-posting |
| Audit | `accounting.audit.view` | — |
| Settings | `accounting.settings.view` | edit, account-mapping |
| Overview | `workforce.overview.view` | — |
| Employee directory | `workforce.employees.view` | create, edit, bulk, onboarding |
| Organization | `workforce.organization.view` | branches, departments, cost-centers |
| Contracts | `workforce.contracts.view` | create, activate, reminders |
| Documents | `workforce.documents.view` | upload, download, delete |
| Recruitment | `workforce.recruiting.view` | openings, candidates, transition, hire |
| Performance | `workforce.performance.view` | cycles, generate, review, submit, close |
| Attendance & shifts | `workforce.attendance.view` | shifts, punch, approve |
| Devices | `workforce.devices.view` | register, map, ingest |
| Leave | `workforce.leave.view` | request, approve, reject, accrual |
| Overtime | `workforce.overtime.view` | request, approve, reject |
| Absences | `workforce.absences.view` | record, approve, reject |
| Holidays | `workforce.holidays.view` | edit, delete |
| Salary history | `workforce.salaries.view` | edit |
| Earnings | `workforce.earnings.view` | edit, delete |
| Deductions | `workforce.deductions.view` | edit, delete |
| Loans & advances | `workforce.loans.view` | edit, repayment |
| Adjustments | `workforce.adjustments.view` | edit, approve, void |
| Payroll runs | `workforce.runs.view` | create, calculate, approve, disburse |
| Payroll reports | `workforce.reports.view` | register, comparison, reconciliation, bank-file, income-tax, social-security, journal-export |
| Ledger mapping | `workforce.mapping.view` | edit |
| Settlements | `workforce.terminations.view` | calculate, record |
| Compliance | `workforce.compliance.view` | edit, template |
| Imports | `workforce.imports.view` | employees, adjustments |
| My workspace | `workforce.self.view` | own-payslip, own-document, request-leave, request-overtime, my-review, acknowledge-review |
| Notifications | `workforce.notifications.view` | read, mark-all, send-contract, send-payroll |
| Audit | `workforce.audit.view` | — |
| Settings | `workforce.settings.view` | edit |

Keep page links on the least privileged usable GET. An issue recipient may see only their own records. Employee self-service uses own-object scopes even when a document ID or print/download URL is supplied directly. PDF/CSV exports, feed/search suggestions, badge totals, and dashboard panels must additionally authorize the data they include. Register extra contribution keys mechanically as `<module>.<feature>.{search,widget,notify,schedule}` **only where implemented**. A worker's feature and service permission do not grant the recipient permission to read the result. Device ingestion and background work use dedicated service grants; staff sidebar grants are unnecessary for machines. The settings and grant editor is available to tenant admins inside existing administrative navigation. SaaS license issuance is a platform operation.

## 5. Permission matrix and example profiles

The following are assignable presets, not role checks in controllers. Every grant is the intersection of the preset, individual overrides, license and enabled features. Grant names refer exactly to §4. Expand a listed feature name to its page `.view` only unless actions are listed. All omitted cells/actions deny. Unqualified names in each column take its module prefix. Filters constrain records before pagination, counts or exports.

| Profile | Core | Inventory | Accounting | Personnel & payroll |
|---|---|---|---|---|
| Lab administrator | Existing core admin | All human capabilities | All human capabilities | All human capabilities |
| Clinical technician | Existing production grants | Optional own issues only by explicit assignment | — | Optional own self-service by explicit assignment |
| Warehouse keeper | Shared staff shell | overview, materials, warehouses, suppliers, movements + detail/receive/issue/return/transfer, builds + open/assign/consume/discard | — | — |
| Procurement | Shared staff shell | materials, suppliers, orders + create/order/pdf/suggestions/suggestion-action | — | — |
| Accountant | Shared staff shell | — | overview, accounts, contacts + link/customer-statement/supplier-statement, journals + create/post, sales + create/post/credit, purchases + create/post/credit, payments + receive/pay-supplier/allocate, reports + all seven reports, reconciliation + preview/accept/retry | — |
| HR officer | Shared staff shell | — | — | employees + create/edit/onboarding, organization + branches/departments/cost-centers, contracts + create/activate, documents + upload/download, leave/overtime/absences + approve/reject, attendance + shifts/approve, holidays + edit, recruiting + all, performance + all |
| Payroll preparer | Shared staff shell | — | — | employees, salaries, earnings, deductions, loans, adjustments + edit, runs + create/calculate, reports + register/comparison/reconciliation |
| Payroll approver | Shared staff shell | — | — | runs + approve, reports + register/reconciliation. Reject own run approval when actor equals preparer. Disbursement is a separate grant. |
| Employee | Shared staff shell | issues + accept/reject, own only | — | self + all, notifications + read/mark-all, own only |
| Two-feature user | Shared staff shell | materials.view only | journals.view only | — |
| Read-only auditor | Shared staff shell | audit | audit, reports + trial-balance/general-ledger | audit |
| No grants / client portal | Sign-out plus neutral page / existing client portal | — | — | — |

“All human” includes high-risk actions only for a tenant admin inside an enabled/licensed feature. Preserve period locks, two-person approval constraints and ownership policies even for admins. Require an explicit system identity for scheduled processing (for example leave accrual, contract reminders and journal reconciliation) and per-device scoped permission for attendance ingestion. Do not use the host admin bit as a license bypass. The two-feature example lands on Materials if both groups are available, Journals if only Accounting is available, otherwise the neutral page. A core user with permission 103 alone lands on Cases if their historic landing is inaccessible.

## 6. Data, migration and rollback

### Schema and keys

| Location / tables to create | Columns, uniqueness and owner |
|---|---|
| Platform control store: `ext_licenses`, `ext_installations`, `ext_features` | License subject UUID/serial/payload/signature. One installation per (workspace UUID, package key), with version, state, enablement epoch, revision, migration checksum and last error. One override per (workspace, feature key). Use the landlord store for SaaS; create separate platform tables in the single-copy DB for standalone. Never add columns to the existing tenant table. |
| Tenant platform: `ext_principals`, `ext_grants`, `ext_access_audit` | A staff ID links to an access profile, managed/legacy mode, revision. Grants unique on (principal kind, principal ID, capability); deny overrides allow. Keep core numeric roles/pivots intact. Administrative mutations record actor, previous and new value. |
| Tenant platform: `ext_schema_log`, `ext_source_links`, `ext_outbox`, `ext_deliveries` | Migration key, checksum, state and ordinal; source fingerprint and provenance mapping unique on (package, source system, entity kind, legacy ID); outbox origin, revision, event ID, sanitized payload and active subscriber set. Consumer receipt unique on (consumer, origin, source ID, revision, event kind). No foreign key to an optional peer or across DBs. Tenant connection provides isolation. |
| Inventory: `inv_*` | Port I domain schema and constraints using the mapping in Appendix A. Add `inv_open_units` (item, originating batch, unique physical label, state, opened/discarded time and actor), `inv_runs`, `inv_run_jobs`, `inv_run_units`, `inv_clinical_material_links`, `inv_bill_receipt_links`. Unique run/job, run/unit and source bill/receipt pairs. Use integer thousandths for quantities, four-place source values for procurement. |
| Accounting: `acc_*` | Prefix A domain schema including native sales, allocations, journals and triggers. Add `acc_contact_links` unique by (source kind, source ID), `acc_posting_sources` unique by (origin, document kind, ID, revision, posting role), `acc_unapplied_receipts`, `acc_source_allocations`, `acc_reconciliation_items`, `acc_reconciliation_cursors`. Store account/document currency, effective date, immutable source amount, carrying amount and journal link. Map native bank/cash and receiver/collector separately. |
| Personnel: `wf_*` | Prefix W tenant business schema (§ Appendix A). Preserve employee, organization, salary, payroll, leave, attendance, document, recruitment and review histories. Staff link nullable/unique; employees may lack logins. Add `wf_payouts` with unique settlement reference, run, amount, currency, actual payment date, account reference and recipient allocations. Reference accounts by stable external key so W can record a confirmed payout alone. |

Appendix A is the source migration manifest. For every domain table use its prefix + original table name; rewrite raw SQL, foreign keys, indexes, views, fixtures, validation rules, ORM pivot names and trigger target names too. Keep identifiers within the actual database limit using short explicit names plus deterministic eight-character hash suffix when long. Preserve FK actions inside each domain. Framework tables, tenants, credentials, roles and permissions are exceptions in §2; port purpose, never overwrite host records. Use a module-scoped audit/notification table for module data. Preserve existing source decimal scales and string-valued arithmetic. Round to the tenant currency precision **once per financial document** at posting and retain the source four-place amount, rounded result and any rounding difference. Do not enable unsupported base currencies or invent exchange rates.

### Conditional installation, import and cutover

1. Inventory the actual schema, DB engine, trigger privileges, tenant currency, table counts, duplicate natural keys, source versions and previous basenames on a verified restorable backup. Identify the target DB by UUID, not host input. Compare data checksums on a consistent snapshot. Production import principals get read-only access to source databases. Record a mapping per real source database/company. No matching on display name, coincident IDs or phone alone.
2. Install neutral platform metadata only. Acquire one advisory lock per workspace/package, write an installation intent, run **only that package's** manifest migrator. Ordinary core migration and tenant provisioning must never scan optional migration paths. The package runner has an independent migration ledger; honor any applied core migration basename recorded before relocation.
3. For existing I tenants with historical tables, keep those tables, rows, IDs and grants. If permission 134 has the historical label, translate its current holders to only the legacy actions (list/create material, receipt/issue, movements, supplier list/create if present). Do not grant disposal, payroll, procurement or journal permissions. A different label at 134 is a collision: do not change it. New tenants need no numeric 134. Create an entitlement preserving already deployed inventory functions at cutover before switching their UI. Where only the first migration ran, import material/movements and treat supplier metadata as unavailable. Do not execute archived historical scripts to create empty legacy tables on a fresh tenant.
4. Use read-only staging snapshots and `ext_source_links` for all identities. If both warehouse sources exist, stage them in distinct origin namespaces. Link only reviewed duplicates. Restrict activation if they represent the same physical quantity without a verified crosswalk. Legacy inventory has no true warehouse/batch records: use “Original store” and one synthetic historical batch per material, replay receipt/issue history by source sequence, preserve business timestamps/actors. Compute and document a single opening adjustment for the difference between verified opening stock and replay; refuse negative balances or unexplained count mismatches. Imported historical IDs remain resolvable through old URLs and request UUID retries. Preserve supplier and receipt references where present.
5. Full inventory import order: catalog/units/attributes → suppliers and associations → warehouses/batches → immutable movements and lines → balances checked against movement history → supplier entries and reversal links → purchase orders, receipt links, acknowledgement events and audit. Load dependencies for forward references via a second pass. Rebuild historical statements against the source by supplier and date. A supplier's opening entry is applied once.
6. Accounting order: company and currencies → periods/years → account tree → account mappings/contacts/tax and FX → source documents and lines → journals/lines/payment allocations → source links, triggers and integrity checks. Stage cycles such as company control-account IDs before final FK validation. Load historical posted rows offline before enabling target immutability triggers. Never suspend protection on a serving ledger. Native accounting history remains authoritative for already posted imports. For clinical history, use a verified complete-history replay **or** a reconciled opening balance at a boundary, never both for the same period. Default to first day of the next open period after the latest verified closed balances. Mark earlier IDs as covered; include new events on/after cutoff. Handle backdated prior-period corrections in the next open period with original effective-date reference and review. An unknown account, FX rate or close-date conflict goes to reconciliation; never make up a posting.
7. Personnel order: organizations and compliance versions → staff links/employees → contracts and salary histories → attendance/leave/overtime/loans and repayments → payroll runs/payslips, snapshots and existing approval/lock data → documents/files, reviews, audit and notifications. Preserve actor provenance for staff without a host login through source ID plus display snapshot; do not create accounts or import password hashes automatically. Copy private files to tenant-scoped protected storage and verify hashes before publication. Do not resend imported payroll notices or pay historical runs again.
8. Rehearse with a production-shaped copy, then use a short, scoped source-write freeze and final delta for donor cutover. Core clinical writes remain available; the accounting reconciler catches overlap. When a tenant uses the existing embedded warehouse, fence its own writes at cutover, drain transactions, compare counts/quantities/statements, and switch its canonical writer atomically. Compatibility endpoints use the same new writer after cutover. Publish installed schema checksum and ready flag only after checks pass. Failed install stays disabled and retry resumes from completed steps.

### Migration failure and activation protocol

Implement the control state machine as `absent → installing → staged → ready`. Only `ready` plus an enabled entitlement can serve requests. On failure record the failed migration key and remain unavailable. Use a dedicated same-connection MySQL/MariaDB advisory lock named from the workspace UUID and package key; verify the target database name before applying any DDL. For each migration step record its expected columns, scale, keys, constraints and postcondition. If a table already exists, compare its full signature. Resume incomplete matching work, mark an already completed step only after its postcondition succeeds, and stop on mismatch. MySQL DDL can commit independently of the application transaction. Never infer success from table existence alone. Validate each migrator twice against an empty schema, a partial schema and a production clone. The rollback journal records which objects this deployment created.

Bootstrap the neutral metadata tables out of band before activating the generic hooks. During a rolling deploy, an installation without metadata serves core with an empty optional catalog. Pre-stage the verified grant and compatibility dataset for tenants already using inventory before routing them onto the new release. A DB outage yields an unavailable optional catalog; it must not accidentally open access or have the billing writer wait for accounting.

Use a neutral, always-available workspace configuration record to identify extension-managed-only principals even if their last package was removed. Never infer permission to use generic authenticated clinical routes just because a user can sign in. For pre-existing core users, preserve their recorded access mode; attaching an optional role does not silently convert them into a different core role. Ensure that login redirects and a direct visit to the same destination call the same access classifier.

### Stock handling and posting acceptance

* A single-use screw issued against a job deducts one. Opening a pack counted by individual screws changes no piece count. A disc or bottle configured for opened-unit tracking moves once from sealed to in use. Later builds can reference the same disc. Discard changes its state and removes it from the open count. Never report unknown remaining capacity as a measured quantity. A failed/remilled job may reference successive runs. General alcohol and gloves can be issued to a department.
* Clinical receipt example: 100 JOD applied invoice, 10 JOD discount already included, 40 JOD paid → 50 JOD owed when the original gross was 100. Two replays still produce one customer receipt effect. If the stored applied invoice amount itself is 100 **after** discounts, the balance is 60. The stored net amount and existing statement logic decide which applies.
* If the person already has a financial contact, map the dentist to that contact. Missing versus multiple candidate contacts generates a review item; allow a new contact once identity is confirmed. For supplier and payroll links, use the effective company chart mapping; if unavailable keep upstream operations working and flag unposted amounts for authorized users.

### Reversibility

Operational rollback disables the extension, increments its epoch, drains/rejects stale work, rolls back application routing and retains every source, package table, attachment, audit trail and posted journal. Take a verified cutoff snapshot and a manifest of row/file hashes before promotion. For a nonempty module, roll back schema versions by switching to a retained compatible reader or shadow-table version with a verified backfill. Never run donor destructive downs, `migrate:fresh`, truncate a live table, or restore an old whole-tenant snapshot over newer core writes. Empty tables created solely by a failed fresh install may be removed in reverse dependency order only after a zero-row/no-newer-write check. Maintain additive expand/contract compatibility for one release. To revert a live I tenant back to the legacy writer, first reverse-project representable post-cutover quantities/history into a verified shadow, retain all richer events, and reconcile. If that projection cannot preserve valid operations, keep the package writer/files pinned, disable new features and serve its compatibility routes. Do not promise that an older executable can represent richer data.

## 7. Branding and UI cutover

Use **Solent** for product identity. Section labels describe functions: Inventory, Accounting, Personnel & payroll. Honor existing tenant letterhead/logo settings where core already supports them. Use existing `resources/views/layouts/app.blade.php`, `resources/views/components/solent-theme-assets.blade.php`, `config/branding.php`, `app/Support/Branding/BrandingManager.php` and the host print layout for appropriate documents. Keep module CSS inside `[data-solent-module="<key>"]`; load assets only on enabled pages. Inherit host Cairo typography, colors, sticky-header behavior, logical spacing, focus, and dark/light variants actually supported by the host. Tables, print, emails, errors and downloadable filenames have EN/AR coverage. Numbers, IDs and account codes use isolated LTR spans in RTL.

**Exact literal substitution convention.** To keep retired names out of prose while identifying exact source strings, let Tᵢ be the Latin brand token before the space on line 1 of I `.env.example` (strip quotes and assignment); Tₐ the complete value of A `.env.example:1`; T𝓌 the middle token of W `app/Http/Controllers/BiometricEventController.php`'s three-hyphen device header (the token immediately after `X-`). Match these tokens case-insensitively, also their lowercase/uppercase, kebab/snake derivatives, historical Arabic spellings in I files, and the exact Arabic/English values at W `resources/lang/{ar,en}/hr.php:4`. In the table below, braces mean literal substitution of the token; they are not shipped text.

| Check | Source surface and exact value or selector | Target |
|---|---|---|
| ☐ Product shell and titles | A `resources/views/layouts/app.blade.php:1–2` title default and header `{Tₐ}`; A `resources/views/auth/login.blade.php`; I/W donor login and root layouts | Retire the entire shell/login. Solent navigation and title helper owns the result. Use host title plus translated page name. |
| ☐ Packages and operational keys | A `composer.json`, `config/{app,cache,database,mail,session}.php`, `.env.example`; I `config/stock.php`, `config/database.php`; W `config/app.php`, `config/mail.php`, `.env.example` | Omit source manifest names, cookie/DB/cache/mail defaults and shared-auth configuration. Use `solent.modules.<key>` for new settings; existing Solent cookie and credential stores remain authoritative. |
| ☐ Commands and device compatibility | A `app/Console/Commands/InstallLedgerOne.php`, `app/Console/Commands/LedgerIntegrityCheck.php` signatures `{Tₐ-lower}:install`, `{Tₐ-lower}:integrity-check`; W `app/Http/Controllers/BiometricEventController.php` header `X-{T𝓌}-Device-Token` | Use `solent:modules install` and `solent:modules verify`. Device route `/api/m/workforce/devices/{id}/events`, header `X-Solent-Device-Token`. Reconfigure each enrolled device and verify one deduplicated punch before disabling its old endpoint. |
| ☐ Messages and exports | W `app/Notifications/ContractExpiringNotification.php`, `PayrollApprovedNotification.php`: `{T𝓌} contract expiry`, `{T𝓌} payroll approved`, `Open {T𝓌}`; I `app/Http/Controllers/MovementController.php`: `{Tᵢ-lower}-movements.csv`; I `app/Services/InventoryService.php` recipient validation | Translate subjects/actions via package language files; use “Open Solent”, “Solent payroll approved”, “Solent contract expiry”, `solent-inventory-movements.csv`; validated Arabic recipient message references active staff. Keep source proper nouns entered by customers unchanged. |
| ☐ Logo, icon, local storage, QR, PDF and print | I `public/assets/{logo_hor.svg,logo_horiz.svg,sigma_favico.png,sigma-logo.png,sigma-statement-logo.jpg,sigma-symbol.png,favicon.png,stock-login-background.webp}`, `public/favicon.ico`, `resources/views/purchase-orders/document.blade.php`, `resources/views/pages/supplier-statements.blade.php`. Check PDF metadata, alt/title, image pixels and download headers. | Do not copy these assets. Use the same tenant/Solent mark, icon and print/header provider as core. Replace hardcoded absolute hyperlinks, localStorage keys and device URLs in ported features. Do not import old generated JS bundles. |
| ☐ Database and imports | Source migration/trigger/command names with a retired token; see Appendix A and the file list below. | Fresh target identifiers use neutral prefixes. Preserve historical basenames only in compatibility/import metadata. Never rename a populated core table merely for branding. Technical compatibility aliases are private to the migration/legacy URL adapter. |
| ☐ CI completion | Search case-insensitively in emitted HTML, assets, translations, route list, config dump, localized email and PDF text/metadata; visually check logo and favicon. Also check JS strings, form errors and persisted UI settings. | Zero old brand tokens or donor logos on any user-visible surface. Allow vendor license notices and original input paths/legacy provenance outside shipped UI. |

**Source-file inventory.** These are actual file matches from the audit. Numbers identify sample hit lines; scan each whole file, including generated or compacted lines. Files rejected entirely need no individual rewrite. Inspect adjacent generators as well as generated output. Do not edit donor repositories.

| Root | Exact source file | Hit lines |
|---|---|---|
| I | `.env.example` | 1, 26, 27 |
| I | `app/Console/Commands/StockUser.php` | 14, 21, 24 |
| I | `app/Http/Controllers/MovementController.php` | 103 |
| I | `app/Http/Controllers/PurchaseOrderController.php` | 9, 19 |
| I | `app/Http/Controllers/StockController.php` | 57 |
| I | `app/Models/User.php` | 29 |
| I | `app/Services/InventoryService.php` | 68 |
| I | `app/Services/SigmaAvatar.php` | 7, 20 |
| I | `app/Services/StockQuery.php` | 63 |
| I | `config/database.php` | 33, 35, 36 |
| I | `config/stock.php` | 5 |
| I | `database/migrations/2026_11_09_000003_add_issue_recipient_to_movements.php` | 12 |
| I | `database/migrations/2026_11_22_000001_create_dashboard_alert_dismissals.php` | 11 |
| I | `database/migrations/2026_11_27_000001_create_purchase_orders.php` | 19 |
| I | `database/shared-migrations/2026_11_02_000002_add_stock_role_to_sigma_users.php` | 9, 13, 14 |
| I | `public/src/alpine.js` | 1 |
| I | `public/src/app.js` | 38, 246 |
| I | `public/src/datetime-picker.css` | 1 |
| I | `public/src/datetime-picker.js` | 1, 198, 934 |
| I | `public/src/login.css` | 1, 142, 143 |
| I | `public/src/purchase-orders.js` | 394 |
| I | `public/src/styles.css` | 636 |
| I | `resources/views/auth/login.blade.php` | 6, 22, 23 |
| I | `resources/views/pages/index.blade.php` | 16 |
| I | `resources/views/pages/materials.blade.php` | 16 |
| I | `resources/views/pages/movements.blade.php` | 16 |
| I | `resources/views/pages/operations.blade.php` | 16 |
| I | `resources/views/pages/purchase-order-create.blade.php` | 16 |
| I | `resources/views/pages/purchase-order.blade.php` | 16 |
| I | `resources/views/pages/purchase-orders.blade.php` | 16 |
| I | `resources/views/pages/settings.blade.php` | 16 |
| I | `resources/views/pages/supplier-statements.blade.php` | 16, 53 |
| I | `resources/views/purchase-orders/document.blade.php` | 21 |
| A | `.env.example` | 1 |
| A | `app/Console/Commands/InstallLedgerOne.php` | 5 |
| A | `app/Console/Commands/LedgerIntegrityCheck.php` | 5 |
| A | `composer.json` | 2 |
| A | `config/app.php` | 3 |
| A | `config/cache.php` | 2 |
| A | `config/database.php` | 7 |
| A | `config/mail.php` | 2 |
| A | `config/session.php` | 2 |
| A | `resources/views/auth/login.blade.php` | 1 |
| A | `resources/views/layouts/app.blade.php` | 1, 2 |
| W | `.env.example` | 1 |
| W | `app/Http/Controllers/BiometricEventController.php` | 4 |
| W | `app/Notifications/ContractExpiringNotification.php` | 4 |
| W | `app/Notifications/PayrollApprovedNotification.php` | 4 |
| W | `config/app.php` | 3 |
| W | `config/mail.php` | 1 |
| W | `resources/lang/ar/hr.php` | 4 |
| W | `resources/lang/en/hr.php` | 4 |

## 8. Implementation sequence and commit gates

All files below are future changes. `P` = `app/Support/Extensions/`; `E` = `app/Extensions/`. Brace lists name separate files. For source models/services moved as a family, use the exact source basename under the stated destination and update its namespace. For form actions use the deterministic rule in Appendix B. Each row is independently reviewable; rows with multiple business families are repeated as one commit per named family. No tenant exposure until its package gates pass.

| Commit | Requires | Exact files / change | Acceptance |
|---|---|---|---|
| 01 · Baseline | None | Add `tests/Integration/Modules/{CoreBaselineTest,CoreSchemaSnapshotTest}.php`. Record existing allowed route, UI/DOM, assertion, statement and DB-schema snapshots from the pinned host and source business fixture results on disposable DBs. Inventory actual deployed schema separately. | Existing suites run on a clean baseline; deviations, including pre-existing failures, recorded before integration. Route/permission fixtures include a tenant with and without existing inventory. |
| 02 · Runtime parity | 01 | Add `P/Rendering/PdfRenderer.php`, `packages/solent-pdf/{composer.json,composer.lock,scoper.inc.php}`, `tests/Integration/Modules/{DependencyParityTest,ArabicPdfTest}.php`. Build privately namespaced mPDF using the I lock as dependency input. Port decimal rounding to an adapter using the host Brick Math version. | Single host autoloader/runtime, no change to host framework lock. Compare inventory four-place arithmetic, payroll JOD, generated PDF contents and actual Arabic glyphs against fixtures. Redis worker and synchronous test driver operate independently of clinical jobs. |
| 03 · Discovery | 01 | `P/{Manifest,ManifestCompiler,Registry,ModuleUrl}.php`, host `app/Providers/ModulesServiceProvider.php`, `tests/Integration/Modules/DiscoveryTest.php`. Add pure descriptors and compiled release index. | Core boots with no package roots, with one root and with an additional test-only fourth root. Duplicate route/key rejected. No optional SQL, aliases or schema probing at boot. |
| 04 · License and migrations | 03 | `P/{LicenseVerifier,WorkspaceScope,Capabilities,SchemaRunner,ControlStore}.php`, `P/Console/ModulesCommand.php`, `P/Database/{Control,Tenant}/0001_create_extension_metadata.php`. Implement `solent:modules preflight/install/import/verify/enable/disable/rollback` as command actions with explicit `--workspace` and `--module`; import accepts `--dry-run`, `--source`, `--cutoff`. Store signing verification keys outside tenant write control. | Invalid signature/tenant fails closed; repeated installs are idempotent, failed DDL resumes (§6), missing optional module cannot provision tables. |
| 05 · Access, landing, routes | 04 | `P/{AccessPolicy,AllowedLanding,TenantRouteMatcher,ManagedStaffBoundary,ExtensionDispatcher,CoreRouteAccess}.php`, `P/Http/{AccessController,SettingsController}.php`, `P/Resources/views/{access,settings,no-pages}.blade.php`; §3 route, middleware, user-edit and redirect hooks. | Portal stays isolated; blocked clinical search and API for module-only users; missing/disabled denied before binding. Disabled last feature invalidates stale intended routes immediately. |
| 06 · Sidebar and UI composition | 05 | `P/{MenuBuilder,SearchRegistry,WidgetRegistry,NotificationRegistry}.php`, `P/Resources/views/{groups,search,widgets}.blade.php`, §3 shell hooks; `tests/Integration/Modules/{Sidebar,Landing,Localization}Test.php`. | Identical permitted legacy core links, order and positions aside from explicit integration slot/teaser changes. Keyboard/mobile/RTL tests pass. No empty groups, data badges or unanswered deep links. |
| 07 · Integration delivery | 04–05 | `P/Contracts/` files in §3; `P/{Outbox,DeliveryWorker,ReconcileSources,ScopedScheduler}.php`, `tests/Integration/Modules/{LateDisable,DuplicateDelivery}Test.php`. | Transaction rollback emits nothing, duplicate dispatch posts once, two tenants on one worker do not share context. Re-enable previews missed history, no obsolete notifications. |
| 08 · Inventory compatibility | 03–07 | `E/Inventory/{manifest.php,Routes/web.php,Routes/api.php,Adapters/LegacyInventory.php,Adapters/InventoryImporter.php,Database/Migrations/0001_inventory.php}`. Extract the two historical scripts into its `Database/Legacy/`; move legacy route tests under `E/Inventory/Tests/LegacyInventoryTest.php`. Snapshot source request/response contracts and retain ID aliases. | Materials/issue/receipt/supplier pages work with old URLs, client payloads and request UUIDs. Quantities match exactly. Fresh installs avoid permission 134 writes. Core without package boots on fresh/upgrade. |
| 09 · Warehouse | 08 | I `app/Services/{InventoryService,IssueAcknowledgements,PurchaseReturns,StockQuery,DashboardAlerts}.php` → `E/Inventory/Domain/`; I `app/Models/*.php` excluding User → `E/Inventory/Domain/Models/`. Receiver workflow from I companion `app/Services/StockIssues.php` → `E/Inventory/Adapters/StaffIssues.php`. Add `E/Inventory/Domain/{OpenUnitService,BuildUsage}.php`. | FEFO/FIFO, precision, shortages, concurrency, returns, issues and rejections preserve original behavior. A disc can serve multiple builds and be discarded once. A direct issue reduces on-hand once. |
| 10 · Procurement | 09 | I `app/Services/{PurchaseOrderCatalog,PurchaseOrderModes,PurchaseOrderService,PurchaseOrderSettings,PurchaseOrderSuggestions}.php`, `app/Http/Controllers/{PurchaseOrderController,PurchaseOrderSuggestionController,SupplierStatementController}.php` → same basenames under `E/Inventory/Domain/` or `Http/Controllers/`. Add `E/Inventory/Adapters/SupplierAccountPublisher.php`. | Order, receipt, partial return, PDF, supplier opening/payment/reversal and period statement reconcile with source. I works alone. |
| 11 · Accounting engine | 02–07 | `E/Accounting/{manifest.php,Routes/web.php,Routes/api.php,Database/Migrations/0001_ledger.php,Database/Migrations/0002_immutability.php,Adapters/AccountingImporter.php}`. Port A `app/Services/{JournalService,PeriodService,YearEndService,FxRevaluationService,IntegrityService,SequenceService}.php` → `E/Accounting/Domain/`. | Balanced journals, period/year locks, company isolation, direct-write immutability and identity of reversals proven in production DB engine. |
| 12 · Documents and reconciliation | 11 | Port A `app/Services/{SalesService,PurchaseService,PaymentService,DocumentMathService,DocumentBalanceService,ReportService}.php` → `E/Accounting/Domain/`. Add `E/Accounting/Adapters/{ClinicalBillingReader,OnAccountReceiptPosting,SupplierPosting,PayrollPosting}.php` and `Domain/StatementReconciliation.php`. Replace A source controllers with scoped equivalents except auth/users. | Clinical and native source links unique, net discount counted once, receipts on account valid, corrections retained, trial balance ties to AR/AP, FX and cutover example. All reports have scoped search/exports. |
| 13 · Personnel and time | 02–07 | `E/Workforce/{manifest.php,Routes/web.php,Routes/api.php,Database/Migrations/0001_people.php,Adapters/WorkforceImporter.php}`. W domain models/services → `E/Workforce/Domain/{Models,Services}/`. Port controllers for attendance, employees, organization, contracts, documents, recruitment, performance, shifts, leave, overtime, imports and self-service per Appendix B. | Ownership and scoped approvals survive direct access. Device token + event deduplication, missed mapping, expiry reminders, upload/download and both languages tested. |
| 14 · Payroll | 13 | `E/Workforce/Database/Migrations/0002_payroll.php`; W `app/Services/{PayrollEngine,PayrollRunService,GlExportService,SalaryProrationService,SscCalculator,ProgressiveTaxCalculator,LoanService,TerminationService,JordanFilingReportService}.php` → `E/Workforce/Domain/Services/`; add `Adapters/ApprovedRunPublisher.php`, `Domain/PayrollPayout.php`. Port remaining services, controller exports and actions in Appendix B. | Approved/off-cycle runs, totals, individual payslips, deductions, taxes, social security, bank and GL export match source snapshots. Download twice has zero financial effect. |
| 15 · Product UI and branding | Each domain engine | For each §4 feature create `E/<Domain>/Resources/views/<feature>/index.blade.php`, `Http/Controllers/<Feature>Controller.php`, `Policies/<Feature>Policy.php`; use `Resources/lang/{ar,en}/ui.php`, `Resources/assets/{module.css,module.js}`, `Database/Seeders/Defaults.php`. Reuse one page per feature; detail/edit partials and actions stay subordinate. No donor assets in core bundles. | Real data and authorized drill-down per link, no stand-in pages. §7 scan, visual snapshots, email/print/CSV and exports pass. |
| 16 · Release | All | `tests/Integration/Modules/{CombinationsTest,PhysicalAbsenceTest,ProductionUpgradeTest,ReconciliationTest,RollbackTest,TenantIsolationTest}.php`, `tests/Browser/ModuleWorkspace.spec.js`; package tests and existing host suites. | All §9 checks pass. Enable one consenting pilot workspace, verify financial/warehouse/HR totals and disable drill, then opt-in tenant by tenant. |

Use namespaced `Resources/lang/{ar,en}/ui.php` in each package. Never load demo seeders, default passwords or arbitrary opening balances. Default seeders are idempotent reference data only. For extended source pages lacking a direct namesake in §4, §4 owns the feature and Appendix B owns its operation; no second public route is left behind.

## 9. Verification and release gates

Run the Cartesian product of the following masks and **every profile in §5** in both SaaS and single-copy modes. Repeat with (a) all roots installed and bits used as entitlement flags and (b) only the roots represented by enabled bits physically shipped. Also verify mixed cases of installed-but-unlicensed, licensed-but-disabled, missing manifest, failed migration and per-feature denial. Test each enable → disable → enable transition with warm route/view/permission caches and a long-lived HTTP and queue worker.

| I | A | W | Reachable groups for a fully granted staff member | Required integration result |
|---|---|---|---|---|
| 0 | 0 | 0 | Core only | Original clinical flows succeed; no optional business queries |
| 1 | 0 | 0 | Inventory | Warehouse, supplier statements and recipient acknowledgement work alone |
| 0 | 1 | 0 | Accounting | Core billing reader, postings and manual documents work alone |
| 0 | 0 | 1 | Personnel & payroll | Independent employee and approved payroll workflows and exports |
| 1 | 1 | 0 | Inventory, Accounting | One supplier posting per bill/payment; no personnel lookup |
| 1 | 0 | 1 | Inventory, Personnel & payroll | Core staff ID usable by each; no financial subscriber |
| 0 | 1 | 1 | Accounting, Personnel & payroll | One payroll accrual and separate settlement; no supplier-inventory query |
| 1 | 1 | 1 | All three | All contracts pass, no duplicated invoice, cash movement or staff identity |

For each cell derive assertions from independently authored expected grants, not the menu builder being tested. Check every page, HTML form, API verb, bulk operation, modal action, search result, count, widget, PDF/CSV and signed download. Verify tenant ownership, own/subordinate record scopes, correct allowed login landing, unauthorized 403, disabled 404 and absence of data from foreign workspaces. Toggle every single feature off while others remain on. Capture DB query events (including schema probes), queue dispatch, notification channels, search/index calls and HTML asset requests. A disabled module has zero contribution at all those surfaces. Check already-open tabs, queued exports and signed URLs after revocation. Check duplicate and out-of-order events, crash mid-consumer-transaction, two concurrent writes and stale workers.

**Data rehearsals.** Run fresh tenant provisioning and core migrations with each set of physical roots. Run upgrades against snapshots of core only, both generations of embedded inventory (including partial supplier deployment), full I with historical bills, A with closed years, and W with locked payroll and files. Test multiple source tenants with colliding IDs. Interrupt halfway through migration and seed/import, retry twice, confirm checksums and totals. Test engine DDL auto-commit, insufficient trigger permission, zero rows, soft-deletes, and db restore. Disable and serve retained data again; verify identical counts/hashes of clinical tables, source data and retained history. Release only on a production-engine rehearsal with its actual SQL modes, privileges and character set.

**Regressions.** Compare before/after on the same anonymized baseline. Run host suites including `TenantAccessControlTest`, `TenantDemoDatabaseTest`, `PartnersPortalTest`, `WorkspaceQuickNavTest`, `CaseInvoiceApplicationSafetyTest`, `CollectorPaymentsViewTest`, `AccountStatementPrintTest`, `CreateCasePageTest`, `OperationsDashboardWaitingTabTest`, `EmployeeProductionBoardV2Test`, `GlobalSearchAuditSafetyTest`, `SolentThemeIntegrationTest`, `MobileLayoutRegressionTest` and `ArabicLocalizationTest`. Move the historical inventory assertions without weakening them; update only the deliberately removed teaser expectation if present. Capture core schema DDL and normalized data checksums before/after extension install/disable. Capture route URLs/verbs, status, payloads and permitted side effects for case creation/editing, jobs, monitoring, delivery, printing, customer statements, discounts, existing sign-ins, help and reports. Compare desktop/mobile and Arabic/English screenshots with the explicitly authorized menu differences masked. No other core regression is acceptable.

**Domain parity.** Port I inventory, supplier accounting, purchase order/return and acknowledgement tests; W calculation, proration, approvals, absence, GL export, notifications, filing, biometric, permission and loan tests; A posting, allocation, FX, immutability and close/reopen tests. Run `php artisan test` for the whole host and included suites, plus browser tests against each release fixture. Expected business invariants include same balance as of date, sum of balanced journals, exact quantities by batch/warehouse, unchanged employee net pay and exactly one financial effect per source revision. A test pass in SQLite alone is insufficient.

## 10. Risks and mitigations

| Risk | Prevent or detect it | Release or recovery decision |
|---|---|---|
| Backport changes salary math, Eloquent casts or lock behavior | Comparison fixtures, decimal strings, production DB tests and locked snapshots | Block the affected package; leave core and independent packages available |
| Existing inventory is actively used | Preserve legacy routes, permissions and ID lookup; cut over one writer under a short fence | Keep existing release serving that tenant until reconciliation succeeds |
| Unmatched contacts, unapplied receipts, unknown cashbox, backdated corrections | Require approved opening cutoff, explicit cash/collector mappings and linked source IDs; expose discrepancies | Hold posting in accounting reconciliation; preserve receipt and host balance |
| License revoked while a request, export, mail or queue task is pending | Check enablement epoch, identity and policy immediately before effect, delivery or file access | Abort the effect, acknowledge obsolete task without touching module tables |
| Framework upgrades or source drift | Pin the audited baselines, re-inventory changed routes/permissions and isolate dependency graph | Treat host modernization separately from module launch |
| Old or incomplete operational data | Backup, restore drill, staged import, deterministic provenance, object hash and accounting totals | Stop the affected import, keep it disabled, report exact missing mapping/variance |
| Accidental second entry or missed core change | Unique origin key, outbox and replayable reconciliation; incremental polling plus full source scans | Preview recovery, reconcile journals with correction entries, never double post |
| UI leaks and sensitive HR information | Gate counts, direct URLs, search, file links, async delivery and tenant-scoped indexes; limit employee directories to display identity | Omit unauthorized items and fail tenant-isolation tests before release |
| Existing unrelated placeholder vs preserving host UI | Replace only the integration slot. Capture other core chrome in the baseline. | Keep unrelated legacy behavior; any broader redesign is a separate change |

## 11. Open questions and prescribed defaults

These concern deployment facts. The defaults below resolve implementation choices; unresolved tenant data blocks only that tenant's activation.

| Question | Recommended answer used by this plan |
|---|---|
| Upgrade the host framework now? | Keep the host lock during this integration. Port domain services and replace incompatible UI layers. Plan framework modernization independently. |
| Which tenant data sets are authoritative? | Use the actual deployed core DB for clinical records. For each other domain select one verified source per tenant and record its provenance. Preserve both legacy histories when different; block an ambiguous overlapping import. |
| Should installing a package enable it for everyone? | Default off. Grandfather only deployed inventory access through an explicit recorded entitlement and a verified legacy permission migration. |
| How to handle a contact already billing in core? | One accounting contact can link to one or more explicitly verified source roles; the clinical client ID selects its customer statement. Never match or merge automatically by display name. |
| How much history to post? | Use reconciled opening balances plus new transactions by default (§6). Replay full history only when source detail is complete, no overlapping ledger already exists and closing balances agree. |
| How to recognize material use? | Select per catalog item: directly deduct on issue, or track open units until discard. Use the existing `jobs.milling_build_id` when present to capture one disc selection per actual build. Core can auto-select a build; require operator confirmation of the physical run/job membership in Inventory before traceability is recorded. |
| What if there is no HR, inventory or accounting license? | Clinical operation remains independent. Staff identity comes from core, financial candidates can be reconciled after enablement and absent integrations skip silently. |
| Can a core change be observed immediately? | Show the original receipt/invoice immediately through the reader. Post accounting effects asynchronously; show last reconciled time and pending exceptions. Choose this over modifying every clinical writer. |
| Do disabled-data retention or expired subscriptions trigger deletion? | Keep data, private files, journals and provenance intact. Disable serving and jobs. Data removal is a separate explicit retention operation, never part of disable or normal rollback. |
| What to do with the unvalidated tax-network connector? | Omit its menus, jobs and public actions. Keep functioning tax reports and codes. Introduce the connector later under its own validated feature key. |

### Handoff acceptance example

With only Inventory enabled, a technician can acknowledge their own issue, and a keeper can receive a disc. Opening that disc moves the counts from 10 sealed to 9 sealed plus 1 open. Referencing it on two builds leaves those counts intact. No accounting or personnel tables are accessed. After Accounting is enabled, preview and post the supplier amount once. Reprocessing the receipt leaves AP unchanged. Disabling Inventory again removes its screens and events, while authorized accountants can still see their own retained posted journals. Apply the same retained-history rule to payroll postings. Do not expose links back to sources whose module or feature is now disabled.

## Appendix A. Source schema crosswalk

Implementation input inventory. The table lists literal table references found in source migrations; also port dynamically generated tables, indexes, checks, triggers and seed operations after checking each body. On a disposable DB build the donor schema and compare its catalog to a normalized target schema using the prefix/exception rules in §6. Every remaining difference needs an explicit exclusion from §2 or §6. Do not execute the original migrations against Solent.

| Source migration path | Table references or purpose |
|---|---|
| I `database/migrations/0001_01_01_000000_create_users_table.php` | users, password_reset_tokens, sessions |
| I `database/migrations/0001_01_01_000001_create_cache_table.php` | cache, cache_locks |
| I `database/migrations/0001_01_01_000002_create_jobs_table.php` | jobs, job_batches, failed_jobs |
| I `database/migrations/2026_10_29_000001_create_inventory_tables.php` | users, app_locks, suppliers, warehouses, materials, batches, balances, movements, movement_lines, audit_logs |
| I `database/migrations/2026_11_02_000001_add_username_to_users_table.php` | users |
| I `database/migrations/2026_11_09_000001_create_material_supplier_table.php` | material_supplier |
| I `database/migrations/2026_11_09_000002_create_material_categories.php` | categories, category_material |
| I `database/migrations/2026_11_09_000003_add_issue_recipient_to_movements.php` | movements |
| I `database/migrations/2026_11_11_000001_add_material_attributes.php` | materials |
| I `database/migrations/2026_11_11_000002_create_supplier_accounting.php` | movements, movement_lines, supplier_entries |
| I `database/migrations/2026_11_15_000001_create_issue_acknowledgements.php` | issue_acknowledgements, issue_acknowledgement_events |
| I `database/migrations/2026_11_22_000001_create_dashboard_alert_dismissals.php` | dashboard_alert_dismissals |
| I `database/migrations/2026_11_26_000001_add_material_brands.php` | brands, materials |
| I `database/migrations/2026_11_27_000001_create_purchase_orders.php` | purchase_orders, purchase_order_items, suggestion_actions, purchase_order_settings, standing_purchase_orders |
| I `database/migrations/2026_12_02_000001_link_receipts_to_purchase_orders.php` | movements |
| A `database/migrations/0001_01_01_000000_create_framework_tables.php` | cache, cache_locks, jobs, job_batches, failed_jobs |
| A `database/migrations/2026_09_05_000100_create_ledgerone_schema.php` | currencies, companies, users, password_reset_tokens, sessions, roles, permissions, permission_role, role_user, fiscal_years, accounting_periods, accounts, sequences, journals, journal_lines, contacts, tax_codes, exchange_rates, sales_invoices, sales_invoice_lines, purchase_bills, purchase_bill_lines, payments, payment_allocations, fx_revaluation_items, company_integrations, jofotara_submissions, audit_logs |
| A `database/migrations/2026_09_05_000200_add_immutability_triggers.php` | raw DDL, triggers or data |
| A `database/migrations/2026_09_05_000300_add_document_immutability_triggers.php` | raw DDL, triggers or data |
| W `database/migrations/tenant/2026_08_29_100000_create_users_and_employees.php` | users, employees |
| W `database/migrations/tenant/2026_08_29_100010_create_compliance_and_holidays.php` | compliance_settings, public_holidays |
| W `database/migrations/tenant/2026_08_29_100020_create_payroll_tables.php` | payroll_runs, payslips |
| W `database/migrations/tenant/2026_08_29_100030_create_leave_and_overtime_tables.php` | leave_balances, leave_requests, overtime_entries |
| W `database/migrations/tenant/2026_08_29_100040_create_termination_and_onboarding_tables.php` | termination_records, onboarding_tasks |
| W `database/migrations/tenant/2026_08_29_100050_create_jobs_table.php` | jobs, failed_jobs |
| W `database/migrations/tenant/2026_09_04_100060_create_employee_earnings.php` | employee_earnings, payslips |
| W `database/migrations/tenant/2026_09_04_100070_create_employee_deductions.php` | employee_deductions, payslips |
| W `database/migrations/tenant/2026_09_04_100080_create_employee_loans.php` | employee_loans, loan_repayments, payslips |
| W `database/migrations/tenant/2026_09_04_100090_create_unpaid_absences.php` | unpaid_absences, payslips |
| W `database/migrations/tenant/2026_09_04_100100_add_salary_proration_to_payslips.php` | payslips |
| W `database/migrations/tenant/2026_09_04_100110_create_employee_salary_histories.php` | employee_salary_histories |
| W `database/migrations/tenant/2026_09_04_100120_create_payroll_adjustments.php` | payroll_adjustments, payslips |
| W `database/migrations/tenant/2026_09_05_100130_add_payroll_approval_and_locking.php` | payroll_runs |
| W `database/migrations/tenant/2026_09_05_100140_create_organization_structure.php` | branches, departments, cost_centers, employees |
| W `database/migrations/tenant/2026_09_05_100150_create_employee_contracts.php` | employee_contracts |
| W `database/migrations/tenant/2026_09_05_100160_create_import_batches.php` | import_batches |
| W `database/migrations/tenant/2026_09_05_100170_create_gl_account_mappings.php` | gl_account_mappings |
| W `database/migrations/tenant/2026_09_05_100180_create_audit_logs.php` | audit_logs |
| W `database/migrations/tenant/2026_09_05_100190_create_notifications_tables.php` | notifications, notification_dispatches |
| W `database/migrations/tenant/2026_09_05_100200_create_shifts_and_attendance.php` | shifts, employee_shift_assignments, attendance_entries |
| W `database/migrations/tenant/2026_09_05_100210_create_biometric_integration.php` | biometric_devices, biometric_employee_mappings, biometric_events |
| W `database/migrations/tenant/2026_09_05_100220_create_employee_documents.php` | employee_documents |
| W `database/migrations/tenant/2026_09_05_100230_create_permission_overrides.php` | user_permission_overrides |
| W `database/migrations/tenant/2026_09_05_100240_add_off_cycle_payroll.php` | payroll_runs, payroll_adjustments |
| W `database/migrations/tenant/2026_09_05_100240_create_recruiting_tables.php` | job_openings, candidates, candidate_applications |
| W `database/migrations/tenant/2026_09_05_100250_create_performance_review_tables.php` | performance_cycles, performance_reviews |

For A, import the business subset of its combined schema migration. Map its internal company to the tenant accounting-company row. Map user references via the verified staff crosswalk and store historical names. Skip native authentication, reset/session and role records. For W, preserve payroll/business audit and employee notification history, and map old permission overrides to explicit grants with an audited translation. Do not import its central tenant/operator DB into a tenant. Skip the I shared-user schema migration in full. Keep statutory parameters/version history from tenant data and seeders, without hardcoding new rates.

## Appendix B. Personnel action parity inventory

Each source path below identifies functionality often hidden behind one screen. Port every listed operation or map it to an existing shared owner. Mutating methods use POST/PATCH/DELETE under a policy and a CSRF-checked form. Presentation-only methods (such as startEdit and clearSelection) become local UI state. Keep original validations and transactional rules. Where one table capability groups several distinct actions (e.g. performance cycles or employee bulk), additionally declare a child switch and permission named `<page-prefix>.<source-method-in-kebab-case>` for each distinct business action. Parent access plus that child are required. Apply the same rule to specialized I/A controller actions under a broad feature and individual report/widget/search/notification providers. Identical keys collapse to one check. No role or flag is inferred from translated labels.

| Source path under W | Methods to account for |
|---|---|
| `app/Livewire/Absences/Index.php` | create, approve, reject |
| `app/Livewire/Accounting/Mapping.php` | save |
| `app/Livewire/Adjustments/Index.php` | save, approve, void |
| `app/Livewire/Attendance/Index.php` | createShift, punch, approve |
| `app/Livewire/Biometric/Devices.php` | create, map |
| `app/Livewire/Company/Settings.php` | save |
| `app/Livewire/Compliance/Settings.php` | save, loadLatest, loadTemplate |
| `app/Livewire/Contracts/Index.php` | create, activate |
| `app/Livewire/Deductions/Index.php` | startEdit, cancelEdit, save, delete |
| `app/Livewire/Documents/Index.php` | upload, delete |
| `app/Livewire/Earnings/Index.php` | startEdit, cancelEdit, save, delete |
| `app/Livewire/Employees/BulkActions.php` | selectVisible, clearSelection, apply |
| `app/Livewire/Employees/Index.php` | startEdit, cancelEdit, save |
| `app/Livewire/Holidays/Index.php` | save, delete |
| `app/Livewire/Imports/Center.php` | import |
| `app/Livewire/Leave/Requests.php` | create, approve, reject |
| `app/Livewire/Loans/Index.php` | startEdit, cancelEdit, save |
| `app/Livewire/Notifications/Center.php` | markRead, markAll |
| `app/Livewire/Organization/Structure.php` | createBranch, createDepartment, createCostCenter |
| `app/Livewire/Overtime/Entries.php` | create, approve, reject |
| `app/Livewire/Payroll/Runs.php` | create, process, approve |
| `app/Livewire/Performance/Index.php` | createCycle, openCycle, generate, closeCycle, editReview, saveReview, submitReview |
| `app/Livewire/Performance/MyReviews.php` | acknowledge |
| `app/Livewire/Permissions/Index.php` | selectUser, save |
| `app/Livewire/Recruiting/Index.php` | createJob, addCandidate, transition, hire |
| `app/Livewire/Salaries/Index.php` | save |
| `app/Livewire/SelfService/Home.php` | requestLeave, requestOvertime |
| `app/Livewire/Terminations/Index.php` | save |
| `app/Livewire/Users/Index.php` | save, toggle |

Route actions not implemented as components are covered by W `routes/tenant.php` and `app/Http/Controllers/`, including authenticated downloads, filings and biometric ingestion. Retire W user/permission UI in favor of Solent access management; duplicate tenant/company profile settings use the host branding context and W-specific payroll settings only. Retire W `routes/web.php` operator functions in favor of Solent platform administration. Use source `routes/console.php` for leave accrual and contract reminders, dispatched through the gated platform scheduler.

No code was changed.
