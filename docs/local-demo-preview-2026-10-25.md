# Local demo-data switch repair

The `solent.test` switch was disabled because its isolated preview database had not been prepared. `DEMO_DB_DATABASE` is unset locally, so the normal template-copy command could not prepare it.

Prepared the deterministic preview database for the local tenant using table definitions only and the existing synthetic demo seeders. No existing clinical records, account credentials, sessions or uploads were copied. The older local schema required a nullable doctor username column in the preview database only.

The preview contains 106 synthetic cases, 8 sample doctors and recent synthetic billing/activity data. Its identity marker matches the local tenant. Checksums of the existing cases, jobs, clients, invoices, payments and users match before and after provisioning.

The guarded helper is `work/provision-local-sample.php`. It runs only in the local application environment on loopback MySQL, refuses unrelated existing databases, and writes only to the derived preview database. Without `--apply`, it reports availability without changes. `--apply --recent` prepares the preview and refreshes its synthetic recent activity.

Verification:

- 18 tenancy/demo behavior tests passed with 62 assertions.
- Browser switch ON and OFF both return HTTP 200; mode persists after reload.
- Doctors, live monitor, classic operations and material reports load with HTTP 200 in preview mode.
- The original real-data mode was restored after browser verification.

This repairs local preview availability. No production database, production configuration or deployment was changed.
