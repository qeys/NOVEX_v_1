# Xisaabiye Technical Audit

**Status:** Audit complete; no application code, database records, or migrations were changed as part of this audit.  
**Scope:** Existing PHP/MySQL application, its public storefront/customer-account surfaces, schema and migration scripts, permissions, and documented workflows.  
**Environment:** Windows/XAMPP PHP 8.3 and the configured local `xisaabiye` database. Database inspection was read-only.

## Executive summary

Xisaabiye is an existing multi-shop ERP with a working PHP/PDO application, shop-scoped business tables, staff permissions, inventory/POS/purchasing/accounting workflows, and a separate pending online-order workflow. The appropriate direction is to harden and incrementally modularize this system—not replace it.

The most important risks are the unauthenticated first-admin bootstrap on an uninitialized deployment, missing explicit CSRF/Origin protection on staff API mutations, verbose exception responses, and the lack of staff-login throttling. The API generally enforces staff authentication, module permissions, and shop scope centrally; public storefront writes have their own CSRF and same-origin checks. Several data relationships are only application-enforced rather than guaranteed by shop-aware database constraints.

Performance is adequate for the inspected sample, but some high-volume endpoints and storefront queries load unbounded histories/catalogs. Online checkout correctly rechecks prices and stock in a transaction and creates pending orders without reducing stock or posting accounting. Product size/color choices are recorded as order options, not independently stocked variants.

No automated test/build manifest was found. All 13 PHP files passed syntax validation. No destructive operation, migration, or business transaction was run for this audit.

## Scope and evidence

- Inventoried 46 project files, including 22 SQL files, the standalone prototype, PHP entry points, scripts, and documentation.
- Reviewed the live schema metadata, foreign keys, indexes, and table counts. The local database contained 35 InnoDB tables across six shops. Notable sample counts included 42 products, 20 sales, 257 sale items, 4 purchases, 335 stock movements, 3 online orders, 27 journal entries, and 66 journal lines. Counts are an environment snapshot, not capacity limits.
- Inspected permission routing and compared the 70 API `case` routes with `modulesForAction()`. `party_transaction` is handled by a dynamic permission branch; no other route was missing from the permission map.
- Reviewed the migration catalog for dependency, rerun, and historical-data risks. Migrations were not executed.
- Ran `php -l` on all 13 PHP files; all passed.
- No PHP unit/integration test setup, Composer manifest, JavaScript package/test setup, or CI configuration was found.

The audit is a source/schema review, not a penetration test, formal accounting certification, load test, or review of a production deployment. The database findings apply only to the configured local database. No production credentials or production database were available or accessed.

## Existing modules and workflows

| Module | Current workflow and important dependencies |
|---|---|
| Shops, users, employees | Admin provisions shops and staff; shopkeepers and employees receive module permissions. Employees inherit the intersection of their own and manager permissions. Staff API requests authenticate against the session and reload active user/shop state. |
| Inventory, categories, product images | Products are shop-scoped; categories and image-management actions support catalog maintenance. Product stock is consumed by POS and adjusted by purchasing, returns, and stock adjustments. |
| POS and sales | POS validates its operational records, saves sales/items and stock movements, and posts financial effects through accounting helpers. Sales feed reports, customer balances, and storefront best-seller ranking. |
| Purchases and purchase returns | Receiving updates stock and product cost, supplier balances/ledgers, and accounting. Returns validate available/returnable stock and reverse relevant operational and financial effects. Purchase attachments are served through authorized paths. |
| Customers and suppliers | Shop-scoped counterparties are referenced by sales, purchases, and receivable/payable transactions. |
| Accounting | `accounting.php` supplies account setup and transaction-scoped, balanced journal posting used by operational workflows. Historical operational data is converted by a separate migration. |
| Reports and AI analytics | Reports aggregate operational/accounting records. AI query analytics stores prompt/response and usage metadata, scoped by shop and permission. |
| Storefront, customer accounts, online orders | Storefront reads visible in-stock products; checkout re-reads current prices/taxes and locks/checks stock within a transaction. It creates a pending online order and item snapshots. Staff confirmation/fulfillment is separate; checkout itself does not reduce inventory or post accounting. Customer pages scope order access to the authenticated customer and shop. |
| Standalone HTML prototype | `index.html` is a separate localStorage-only demo, explicitly without backend authentication or secure multi-shop isolation. It is not the PHP production app. Deployment instructions should clearly identify the supported entry point. |

### Dependency map

```mermaid
flowchart LR
  Shops[Shops and staff permissions] --> Inventory[Inventory and categories]
  Inventory --> POS[POS and sales]
  Inventory --> Purchasing[Purchases and returns]
  POS --> Stock[Stock movements]
  Purchasing --> Stock
  POS --> Accounting[Accounting journals]
  Purchasing --> Accounting
  Customers[Customers and suppliers] --> POS
  Customers --> Purchasing
  POS --> Reports[Reports and statements]
  Purchasing --> Reports
  Accounting --> Reports
  Inventory --> Store[Storefront catalog]
  Store --> Orders[Pending online orders]
  Customers --> Accounts[Customer accounts]
  Accounts --> Orders
  Orders --> StaffFulfillment[Authorized staff fulfillment]
  StaffFulfillment --> Stock
  StaffFulfillment --> Accounting
  Orders --> Reports
```

The diagram distinguishes order creation from fulfillment: the application intentionally does not treat an online checkout as a completed POS sale.

## Findings

Severity reflects likely impact and deployment conditions; confidence reflects confidence in the code evidence.

| # | Severity | Evidence | Finding and impact | Recommended action |
|---|---|---|---|---|
| 1 | **HIGH — conditional** | `api.php:285,354-381` | `setup_admin` is a public action and creates the first administrator whenever `users` is empty. On a newly deployed, publicly reachable instance, an outsider can claim the first admin. The count-then-insert sequence also has no singleton/setup lock, so concurrent first-run requests are not serialized. Password length and input checks do not mitigate first-admin claiming. | Before production exposure, use a CLI/bootstrap secret or one-time deployment secret; serialize first-admin creation in the database and disable the bootstrap path after initialization. Test the fresh-install path. |
| 2 | **MEDIUM** | `api.php:284-335`; `config.php:7-16`; contrast `store_api.php:90-108` | The staff API relies on session cookies (`SameSite=Strict`) but the reviewed request path has no explicit CSRF-token or Origin validation. Strict SameSite reduces cross-site exposure but is not a complete CSRF control for same-site sibling origins or every deployment arrangement. Storefront write requests do perform origin and token checks. | Add a session-bound CSRF token and strict Origin/Referer validation for staff state-changing routes; keep method checks and avoid changing read-only API behavior. |
| 3 | **MEDIUM** | `api.php:4156-4160`; `config.php:176-182` | The catch-all API and PDO connection-failure response return raw exception messages to clients. Database/table/query details can leak and aid reconnaissance. | Log detailed exceptions server-side with a request identifier; return stable, non-sensitive client errors. Keep diagnostics available only in protected logs. |
| 4 | **MEDIUM** | `api.php:388-420` (login flow) | No login-attempt throttle or lockout was found in the staff authentication flow. Repeated password guesses are therefore not rate-limited by the application. | Add bounded per-account and per-IP throttling with safe recovery, audit logging, and tests for lockout bypass/denial-of-service tradeoffs. |
| 5 | **MEDIUM — deployment-dependent** | `config.php:123-134`; `README.md` local XAMPP instructions | Missing database environment variables fall back to `localhost`, database `xisaabiye`, user `root`, and a null password. This supports local XAMPP setup but is unsafe if production inherits the defaults or uses a privileged database account. | Require explicit production configuration and a least-privilege DB account; preserve documented local-development defaults only in development mode. |
| 6 | **MEDIUM — integrity defense-in-depth** | `db/schema.sql` shop-owned tables and foreign keys | Many relationships use separate foreign keys to a record ID and `shop_id`, rather than a composite foreign key proving both records belong to the same shop. Application endpoints generally scope queries by shop, but the schema alone can permit cross-shop references if a future route or maintenance script omits that check. | Audit duplicates/orphans first; add compatible composite unique keys and composite foreign keys incrementally where practical. Do not apply constraints until existing rows are verified. |
| 7 | **MEDIUM — scale-dependent** | `api.php:757-765,1001-1009`; `store_api.php:177-196` | Product and sales list APIs return complete result sets with no pagination. Each storefront catalog request also fetches all visible products and aggregates the shop's entire sale-item history to compute best-seller ranks. Cost and response size grow with catalog/history. | Add bounded pagination and server-side filters/search to staff lists; aggregate storefront ranking efficiently, cache or precompute it, and measure query plans before adding indexes. Preserve current ordering and totals. |
| 8 | **MEDIUM — data governance** | `db/migrate_ai_query_analytics.sql`; `README.md` AI analytics section | AI analytics stores full prompts, model output, and error text; documentation states records are retained indefinitely. Prompts can contain personal or business-sensitive data. | Define retention, redaction, access review, and deletion policy; avoid logging secrets and limit prompt/response exposure to trusted permissions. |
| 9 | **LOW** | `api.php:462-470` | Public `health` reveals the PHP version and configured database name. This is unnecessary deployment fingerprinting. | Return only a generic health state publicly; expose detailed diagnostics behind authentication or to local monitoring. |
| 10 | **LOW — model limitation, intentional for current workflow** | `db/schema.sql` product/order item tables; `store_api.php` checkout | Products have one aggregate quantity. Size/color options are stored as product option lists and order-item text; there is no variant entity or per-variant stock ledger. Aggregate stock checks cannot guarantee size/color-specific availability. | Do not represent these options as independently stocked variants. If variant inventory is required, design variant IDs/SKUs, shop-scoped stock movements, migration/backfill, and POS/purchase/return integration before implementation. |
| 11 | **LOW — operational assurance** | Migration catalog; no test/build manifests found | Migration scripts have mixed rerun characteristics and no central migration-version ledger. Several scripts use information-schema guards or `IF NOT EXISTS`; others are one-time `ALTER TABLE` scripts. `migrate_employee_accounts.sql` is unconditional. The accounting data migration posts journal entries and sets migrated opening balances to zero inside a transaction; it is a consequential conversion, even though it has rerun guards and documentation. | Establish a recorded migration sequence and clone-based verification. Back up, reconcile before/after balances, and obtain an explicit migration runbook before applying any historical-data transformation. |
| 12 | **LOW — configuration-dependent** | `config.php:9-15` | The session cookie `Secure` flag depends on `$_SERVER['HTTPS']`. TLS-terminating reverse proxies can leave this unset unless forwarding is configured, causing cookies to be sent without `Secure` over downstream HTTP. Strict mode, HttpOnly, cookie-only sessions, and SameSite Strict are otherwise enabled. | Configure trusted-proxy HTTPS detection; never trust arbitrary forwarded headers. Verify cookie flags in the actual deployment. |

### Controls observed

- PDO uses exceptions, associative fetches, and native prepared statements (`PDO::ATTR_EMULATE_PREPARES = false`); reviewed query paths commonly bind parameters.
- Staff endpoints require an active session, reload the user, check module permissions, and force non-admin requests to the authenticated user's shop ID.
- Customer storefront/account write paths use CSRF tokens; checkout validates request origin, product visibility, options, quantity, price, tax, and stock on the server.
- Checkout starts a transaction and locks queried product rows. This prevents trusting browser-submitted price/stock, but does not reserve stock after the pending order is committed.
- Session cookies are HttpOnly, cookie-only, strict-mode, and SameSite Strict; session IDs are regenerated on staff login.
- Product-image paths are constrained, images are stored outside the web root, and upload handling validates type/size/dimensions in reviewed paths.
- The database uses InnoDB foreign keys and many shop-scoped indexes. These do not replace application authorization or composite shop-integrity constraints.

## Architecture proposal

Keep the current PHP/PDO/MySQL deployment and existing workflows. Improve boundaries incrementally:

1. Centralize request security helpers (authentication, authorization, shop scope, CSRF/Origin, safe errors) so every staff mutation uses the same policy.
2. Keep business operations in transaction-oriented services for sales, receiving, returns, and online-order fulfillment; make accounting posting part of those same tested transactions.
3. Keep HTTP handlers thin and preserve existing action names/response shapes while clients are migrated.
4. Add a migration ledger/runner only after cataloging deployed schema versions; initially retain explicit, reviewed migration files and avoid automatic production migration at request time.
5. Add automated tests around permission/shop boundaries and financial invariants before changing calculations or historical data.
6. Add pagination and server-side filtering as compatibility-preserving API additions; do not make catalog queries depend on browser-side filtering at scale.
7. Model variants only as a cross-module feature spanning inventory, POS, purchasing, returns, storefront, and online-order fulfillment—not as a storefront-only field.

## Prioritized roadmap

| Priority | Work | Acceptance criteria |
|---|---|---|
| P0 | Harden first-admin bootstrap; staff CSRF/Origin protection; generic client errors; staff-login throttling; production DB credential policy; trusted-proxy cookie handling | Fresh-install bootstrap cannot be claimed remotely; every staff mutation rejects missing/invalid CSRF; sensitive exception text is not returned; login throttling is tested; production startup rejects unsafe DB defaults; production session cookies are Secure. |
| P1 | Add regression tests and migration inventory/version tracking; validate shop-owned foreign-key relationships | Test fixtures cover multiple shops, invalid cross-shop references, permission combinations, and migration from a copy of historical data. Existing records and totals reconcile. |
| P1 | Verify accounting migration and operational posting invariants on a disposable DB clone | Trial balance balances by shop; historical sales/purchases/expenses reconcile; rerun does not duplicate journals; failure rolls back fully. No production migration without approval/backup. |
| P2 | Bound large staff lists and storefront queries; add query-plan measurements and monitoring | Pagination/filtering gives stable sorting; response sizes are bounded; query plans use appropriate indexes; current screens/export semantics remain documented. |
| P2 | AI-log retention/redaction and access policy; health endpoint minimization | Retention and deletion are testable; sensitive values are not stored/returned; public health reveals no environment details. |
| P3 | Variant inventory design, only if required | Approved schema/workflow design covers SKU/barcode, per-variant quantity, stock movements, POS, purchase/return, storefront checkout, pending-order fulfillment, migration, and backfill. |
| P3 | Clarify production/demo entry points and deployment procedures | README differentiates `index.php` backend from `index.html` localStorage demo; operational instructions cover least privilege, TLS, backups, and migration order. |

## Database change and migration plan

1. **Freeze a schema baseline:** export `SHOW CREATE TABLE`, indexes, foreign keys, migration files, and a migration ledger on a non-production copy. The current directory has scripts but no centrally enforced sequence/ledger.
2. **Do not replay scripts blindly:** distinguish fresh-install `schema.sql` from upgrade migrations. Scripts with unguarded `ALTER TABLE` operations are one-time unless verified; guarded scripts still need data-compatibility checks.
3. **Order existing dependencies:** base shop/user/product/customer tables first; categories/product merchandising and images before storefront use; online orders before customer-account order links; accounting schema before accounting data conversion; customer accounts before session/performance additions. AI analytics is operationally separate but references shops/users.
4. **Only additive/compatible changes by default:** inspect current data for duplicates/orphans before adding unique/composite constraints or tightening nullability. Keep historical IDs, sales, purchases, stock movements, journal entries, and customer data.
5. **Treat data conversions separately:** run `migrate_accounting_data.php` only on a restored clone first, compare opening balances and journal totals per shop, test interruption/rollback and rerun behavior, then schedule a backed-up production migration with authorization.
6. **Never change financial formulas or stock posting as part of schema rollout:** introduce explicit reconciliation tests before and after each change.
7. **Variants require a planned relational model:** do not infer stock from `size_options`/`color_options`; migrate only after a product-variant-to-stock-movement model and workflow are approved.

## Regression test checklist

### Authentication, authorization, and isolation

- [ ] First admin can be initialized only by the approved bootstrap procedure; repeat and concurrent initialization are rejected.
- [ ] Staff login/logout, session-ID regeneration, disabled account/shop, employee manager disablement, and inactive shop handling.
- [ ] Login throttling across account/IP combinations and recovery after the throttle window.
- [ ] Missing, invalid, and cross-session CSRF tokens are rejected for every staff mutation; allowed same-origin requests succeed.
- [ ] Every API action has a required permission; employee permissions remain the intersection of employee and manager permissions.
- [ ] Shopkeeper/employee cannot read or modify another shop's products, customers, sales, purchases, files, online orders, or reports by changing request IDs/shop IDs.
- [ ] Database constraints reject cross-shop references where composite integrity is introduced.
- [ ] Customer account order/address actions require matching authenticated customer and shop.

### Financial and inventory regression

- [ ] POS sale, line-price adjustment, customer debt, payment methods, EVC receiving number, stock movement, and journal posting.
- [ ] Purchase receiving, allocations, inventory cost precision/history, supplier payable, attachment authorization, and journal posting.
- [ ] Purchase returns against an order and from stock; quantity caps, stock, supplier balance, tax, and journal effects.
- [ ] Stock adjustments produce the expected movement and balanced journal.
- [ ] Accounting migration on clone: per-shop opening balances, source records, journal line equality, trial balance, idempotent rerun, and rollback on injected failure.
- [ ] Historical reports and invoices retain prior records and references; financial totals reconcile before/after each release.

### Storefront and customer flows

- [ ] Catalog visibility, category/search/sort, product image access and caching, and empty/out-of-stock behavior.
- [ ] Checkout rejects modified price/tax, unavailable product/options, invalid quantity, over-stock, invalid coupon, and invalid CSRF/Origin.
- [ ] Concurrent checkouts cannot oversell beyond the transaction's stock check; pending orders do not reduce stock or post accounting.
- [ ] Guest checkout remains available; registration/login, password reset, remember-me/session revocation, addresses, order details, and ownership checks.
- [ ] Staff confirmation/fulfillment remains the only authorized route to stock/accounting effects; cancelled and completed transitions preserve workflow rules.
- [ ] Mobile layout and request payload/page performance with a large catalog and long sales history.

### Migration/API/performance quality

- [ ] Fresh install and each supported upgrade path from a restored database copy.
- [ ] Migration ordering, rerun safety where promised, failure rollback, backup restore, and no accidental destructive DDL/DML.
- [ ] Every API action has method, authentication, permission, shop-scope, input validation, error-shape, and pagination coverage.
- [ ] Query plans and bounded response sizes for sales/products/orders/reports; use realistic high-volume fixtures.
- [ ] Upload MIME/content/size/path validation, unauthorized retrieval, and deployment-specific storage permissions.
- [ ] PHP lint, JavaScript syntax checks, automated tests, and smoke tests run in CI after test infrastructure is added.

## Limitations and next actions

This audit did not execute migrations, modify the database, run mutations against the live local application, perform a penetration/load test, verify a production reverse proxy, or certify jurisdiction-specific tax/accounting behavior. The local row counts are small and cannot substantiate production-scale performance. Implementing the P0 hardening and establishing repeatable test fixtures are the recommended next steps; no broad feature implementation should precede those safeguards.
