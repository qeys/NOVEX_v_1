# Xisaabiye PHP + MySQL

This project now includes a PHP/MySQL backend scaffold for the Xisaabiye business management app.

See [AUDIT_REPORT.md](./AUDIT_REPORT.md) for the architecture audit, security and performance findings, migration guidance, roadmap, and regression checklist.

## Files

- `index.php` — PHP dashboard front-end
- `api.php` — JSON REST endpoints for records and dashboard data
- `config.php` — database connection settings
- `db/schema.sql` — MySQL table definitions
- `db/migrate_employee_accounts.sql` — adds employee account links to an existing database
- `db/migrate_client_active.sql` — adds the client activation flag to an existing database
- `db/migrate_client_logos.sql` — adds client logo storage to an existing database
- `db/migrate_categories.sql` — creates shop-specific product categories and imports existing product categories
- `db/migrate_purchase_requirements.sql` — adds supplier invoice numbers and purchase dates to existing purchases
- `db/migrate_purchase_orders.sql` — adds generated purchase order numbers, order details, and per-shop order sequences
- `db/migrate_purchase_cost_history.sql` — preserves product cost history when purchase orders are deleted
- `db/migrate_purchase_returns.sql` — adds per-shop purchase returns and return sequences
- `db/migrate_product_price_precision.sql` — increases product and sale unit-price precision to six decimal places
- `db/migrate_receiving_cost_precision.sql` — increases purchase, inventory, and sale unit-cost precision to six decimal places
- `db/migrate_client_no_payment.sql` — adds receiving-number storage for EVC Plus sales
- `db/migrate_sale_invoice_numbers.sql` — adds per-shop sales invoice numbers and business dates, starting new sequences at `INV-23412`
- `store.php` and `store_api.php` — public customer storefront, checkout, and order tracking
- `customer.php` and `customer.js` — shop-scoped customer sign-in, registration, account, profile, and order pages
- `customer_accounts.php` and `customer_notifications.php` — customer account APIs and configurable email/SMS delivery
- `db/migrate_ecommerce.sql` — creates pending online orders and their item snapshots
- `db/migrate_customer_accounts.sql` — adds shop-scoped customer accounts, security tokens, addresses, and online-order ownership links
- `db/migrate_ecommerce_performance_and_customer_sessions.sql` — adds customer session revocation versions and storefront query indexes
- `db/migrate_storefront_upgrade.sql` — adds product merchandising, storefront settings, photos, and coupons
- `db/migrate_product_gallery_sku.sql` — adds product SKUs and a multi-image gallery, preserving existing product photos
- `db/migrate_accounting.sql` — adds account classifications, taxes, and double-entry journals to an existing database
- `db/migrate_accounting_data.php` — migrates existing opening balances and operational records into the journal
- `db/migrate_ai_query_analytics.sql` — creates per-shop AI prompt and model response logs
- `db/seed.sql` — sample shop, product, and customer data

## User and authority workflow

1. The administrator creates each shopkeeper in **Shopkeepers & Authorities** and selects the modules that shopkeeper may use. Include **Employees** so the shopkeeper can manage employee records and logins.
2. The shopkeeper signs in and opens **Employees**. When creating an employee, they enter the employee's email and initial password, then select authorities from the modules already granted to that shopkeeper.
3. Employee access is limited to those selected modules and the shopkeeper's current authorities. Employees cannot manage other employee accounts. Disabling the shopkeeper account also blocks logins for employees managed by that shopkeeper.

The Employees module supports adding, searching, editing, and deleting employees for the selected shop, with monthly salary summaries. Deleting an employee also deletes their linked login.

The Categories module manages each shop's product categories. Existing categories are imported from products during migration. Grant the **Categories** authority to shopkeepers or employees who should create or edit categories. Product names, barcodes, and selling prices can be edited from Inventory; selling prices support up to six decimal places, while sales and accounting totals remain rounded to two decimal places. In Point of Sale, the unit price can also be adjusted for an individual cart line; checkout records the entered price for that sale without changing the product's catalog price. Sales receive sequential per-shop invoice numbers starting at **INV-23412**. New sales use the application's current server date as their business date, displayed as **DD-MM-YYYY**; the actual creation timestamp remains unchanged for audit and ordering. The **EVC Plus** payment method requires the receiving number for that sale and posts the receipt to a separate **EVC Plus Transfers** bank-type account. Historical sales retain their existing IDs and references.

Products added in Inventory start with zero quantity and zero cost. The **Purchases > Orders** workflow creates purchase orders with sequential per-shop order numbers, supplier invoice number, purchase date, local or international type, destination, remarks, and product lines. Creating an order records the full quantities as received immediately, updating inventory cost, stock, supplier payables, and accounting. Unit costs support up to six decimal places. Orders can be filtered by supplier invoice, order number, status, type, supplier, category, and date. Payment terms, due date, discount, shipping, and an invoice attachment (PDF, PNG, JPEG, or WebP up to 10 MB) are also supported. Discount and shipping are allocated proportionally across product lines and affect inventory cost; purchase tax is calculated on the adjusted line amount. Attachments are stored outside the application's web root and served only to authorized users. Invoice number and date can be edited; deleting an order reverses its stock and accounting entries and is blocked if received stock has already been used, accounting has been reconciled, or its credit payable has been paid. Purchases are included in the Purchase Ledger and accounting reports.

Purchase orders include payment terms, due dates, invoice discounts, shipping costs, tax-aware total previews, and invoice attachments. Product costs are retained as purchase history so deleting an order restores the cost from the remaining stock history. The migration backfills prior costs from earlier purchase rows when possible; the initial cost before a product's first recorded purchase cannot be inferred. Deletion is blocked when that unknown baseline would need to be restored, preventing a deleted purchase cost from silently remaining on the product. Run this migration once on an existing database; fresh installations include the history column and lookup index in `db/schema.sql`:

```bash
mysql -u root -p xisaabiye < db/migrate_purchase_cost_history.sql
```

The **Purchases > Returns** workflow records supplier returns either against an original purchase order or directly from current stock. Returns against an order are limited to the remaining unreturned quantity and use that order's recorded inventory cost and tax. Direct returns use the product's current cost and do not reverse purchase tax. Both modes require sufficient on-hand stock, reduce inventory and the supplier balance, create stock movement and supplier-ledger records, and post a balanced journal entry in one transaction. Return records are retained for audit and can be viewed and exported; they cannot be edited or deleted after posting. Run this migration once on an existing database; fresh installations receive these tables from `db/schema.sql`:

```bash
mysql -u root -p xisaabiye < db/migrate_purchase_returns.sql
```

## AI prompt analytics

The **Reports > AI Prompt Analytics** page summarizes per-shop model query volume, success rate, average latency, token usage, estimated cost, and flagged/failed requests. Query records include the full prompt and response and are retained indefinitely. Grant the **AI Prompt Analytics** authority only to trusted users who should be able to inspect this content.

On an existing database, create the log table:

```bash
mysql -u root -p xisaabiye < db/migrate_ai_query_analytics.sql
```

Fresh databases receive the table from `db/schema.sql`. The authenticated `POST api.php?action=ai_query_log` endpoint accepts JSON with `shop_id`, `model`, `prompt`, `output`, `status` (`success` or `failed`), `latency_ms`, `prompt_tokens`, `completion_tokens`, `cost_usd`, and optional `flagged` and `error_message` fields. It uses the current Xisaabiye session and the AI Prompt Analytics authority; the selected shop is enforced from the account for non-administrators. Example request body:

```json
{
  "shop_id": 1,
  "model": "gpt-4o",
  "prompt": "User prompt text",
  "output": "Model response text",
  "status": "success",
  "latency_ms": 1800,
  "prompt_tokens": 120,
  "completion_tokens": 85,
  "cost_usd": 0.00125,
  "flagged": false
}
```

The `GET api.php?action=ai_analytics` endpoint returns summary metrics, the seven-day query trend, and paginated logs, with `status`, `flagged`, and `search` filters. Both endpoints require an authenticated Xisaabiye session. The dashboard remains empty until the AI service sends query events.

## Customer online store

Run the e-commerce migration once on an existing database:

```bash
mysql -u root -p xisaabiye < db/migrate_ecommerce.sql
```

Customers can open the shop-specific link `store.php?shop=SHOP_ID` for a responsive, Xisaabiye-branded storefront with an editorial hero, category navigation, product gallery, featured products, newest arrivals, and best sellers ranked from that shop's POS sales history. Product cards show sale savings and support direct add-to-cart or variant selection. Customers can search, filter by category and price, sort by popularity/newness/name/price, view product descriptions and photos, use a validated coupon, and keep a cart in their browser. The cart shows product photos, unit prices, quantity controls, sale savings, coupon discounts, and estimated tax; checkout includes an itemized order review and flags quantities above the displayed stock. Checkout supports delivery or pickup, cash or EVC Plus, and order tracking by order code and phone number. Prices, coupon discounts, and stock are validated again by the server when an order is submitted. Photos are restricted to PNG, JPEG, or WebP up to 4 MB and stored outside the web root. Large photos are resized and compressed to WebP in supported browsers before upload; storefront image URLs are versioned for safe long-lived browser caching. In Inventory, staff can manage storefront descriptions, photos, options, sale prices, featured status, and visibility. In **Online Orders**, authorized staff can manage hero text, brand color, fulfillment options, and shop coupons. Coupon discounts are recalculated server-side at checkout, expire/usage limits are checked transactionally, and each order retains its coupon and discount snapshot.

The **Online Orders** module includes a shop-scoped e-commerce dashboard with order-status KPIs, completed-order value trends, best-selling products, recent orders, searchable order management, and date-range filters (up to 366 days). Completed online order value is an operational summary, not recognized POS or accounting revenue. Product and image management opens the existing Inventory module; categories remain in Categories; coupons and storefront settings stay within Online Orders. Access follows the existing module authorities, and each API request enforces the authenticated shop. The module also provides a shareable storefront link and lets authorized staff move requests through confirmation, preparation, pickup/delivery, completion, or cancellation. Grant the **Online Orders** authority to shopkeepers or employees who should manage requests. Online orders remain pending requests: they do not reserve stock, decrement inventory, create POS sales, or post accounting entries. Staff should confirm availability and record a sale through the existing Point of Sale workflow when it is fulfilled. Delivery fees are confirmed by the shop and are not included in the checkout total.

For an existing database, first ensure `db/migrate_ecommerce.sql` has been run, then apply the storefront upgrade once (it is safe to rerun):

```bash
mysql -u root -p xisaabiye < db/migrate_storefront_upgrade.sql
```

### Customer accounts

For an existing database, apply the customer-account migration after the online-order tables exist. Back up the database first; the migration is additive and safe to rerun. Fresh installations should import `db/schema.sql` instead.

```bash
mysql -u root -p xisaabiye < db/migrate_customer_accounts.sql
```

After the customer-account migration and storefront tables are installed, run the additive e-commerce performance/session migration:

```bash
mysql -u root -p xisaabiye < db/migrate_ecommerce_performance_and_customer_sessions.sql
```

Customer credentials are stored separately from the legacy `customers` records used by POS and receivables. Accounts are unique per shop, guest checkout remains available, and guest orders are linked to an account only after an OTP is sent to the phone number recorded on that order. Password changes and resets invalidate existing customer sessions and persistent remember-me tokens. Customer orders remain pending requests and do not automatically change inventory, POS sales, or accounting. Since pending orders do not reserve stock, staff must recheck availability before confirming and fulfilling each order.

Set notification-provider variables in the PHP process environment; keep credentials out of source control. SMS uses a JSON POST with `{ "to": "...", "message": "..." }` and a Bearer token. Production SMS endpoints must use HTTPS. Email supports SMTP with optional authentication.

```powershell
$env:XISAABIYE_SMS_URL = 'https://sms-provider.example/api/messages'
$env:XISAABIYE_SMS_TOKEN = 'replace-with-provider-token'
$env:XISAABIYE_SMTP_HOST = 'smtp.example.com'
$env:XISAABIYE_SMTP_PORT = '587'
$env:XISAABIYE_SMTP_USER = 'smtp-user'
$env:XISAABIYE_SMTP_PASS = 'replace-with-smtp-password'
$env:XISAABIYE_SMTP_FROM = 'store@example.com'
$env:XISAABIYE_SMTP_SECURITY = 'starttls'
$env:XISAABIYE_CUSTOMER_BASE_URL = 'https://shop.example.com'
```

`XISAABIYE_SMTP_SECURITY` accepts `starttls`, `ssl`, or `none`; use `starttls` or `ssl` in production. `XISAABIYE_CUSTOMER_BASE_URL` is optional and sets the origin used in email password-reset links. Without a configured provider, the corresponding recovery or verification request returns an explicit delivery error.

For an existing database, run the product gallery/SKU migration after the storefront upgrade. It backfills missing SKUs from each product's existing barcode and imports existing main photos into the gallery; run it once after backing up the database:

```bash
mysql -u root -p xisaabiye < db/migrate_product_gallery_sku.sql
```

Fresh installations receive the SKU and gallery tables from `db/schema.sql`. Administrators with Inventory access can upload up to eight PNG, JPEG, or WebP photos per product, replace or delete individual photos, and choose the main image from **Inventory > Store details**. Product detail pages display the complete image gallery, SKU, barcode, description, category, regular and sale prices, discount percentage, availability, and size/color options. Size and color options share the product's existing stock quantity; inventory is not split into variants. Product images are stored in the sibling `store-product-images` directory, outside the web root; ensure the PHP process can create and write to that directory and include it in backups.

## Setup

1. Install MySQL Server or use the bundled MariaDB in XAMPP.
2. Create the database and import the schema.

Example:

```bash
mysql -u root -p
CREATE DATABASE xisaabiye;
USE xisaabiye;
SOURCE db/schema.sql;
SOURCE db/seed.sql;
```

For an existing database, run the employee-account migration once:

```bash
mysql -u root -p xisaabiye < db/migrate_employee_accounts.sql
```

For an existing database, apply the client activation migration. It is safe to rerun and adds any missing client activation and access-window columns. Set each client's start and end time in **Clients**; access is blocked before the start time and automatically becomes inactive at the end time. Extending an expired client's end time restores access if it was not manually deactivated. Existing clients without dates remain available until you set an access window. Inactive users can sign in only to see the account-inactive notice and contact the administrator. Times use the application server's local time.

```bash
mysql -u root -p xisaabiye < db/migrate_client_active.sql
```

For an existing database, create the product-category module and import current product category names:

```bash
mysql -u root -p xisaabiye < db/migrate_categories.sql
```

For an existing database, add purchase invoice details and optional payment, adjustment, and attachment fields. Existing purchases keep their original purchase date; invoice numbers remain blank until recorded for new purchases. The migration is safe to rerun.

```bash
mysql -u root -p xisaabiye < db/migrate_purchase_requirements.sql
```

For an existing database, add purchase order details and per-shop order numbering:

```bash
mysql -u root -p xisaabiye < db/migrate_purchase_orders.sql
```

Ensure PHP can write to a `purchase-attachments` folder in the parent directory of the application to enable invoice attachment uploads.

For an existing database, run the product price precision migration once to preserve six decimal places for product selling prices and recorded sale unit prices:

```bash
mysql -u root -p xisaabiye < db/migrate_product_price_precision.sql
```

For an existing database, run the receiving cost precision migration to preserve six decimal places for received unit costs and inventory costs:

```bash
mysql -u root -p xisaabiye < db/migrate_receiving_cost_precision.sql
```

For an existing database, add the owner receiving number field to sales:

```bash
mysql -u root -p xisaabiye < db/migrate_client_no_payment.sql
```

For an existing database, add per-shop sales invoice numbering and the sales business-date field. This migration is safe to rerun and does not renumber historical sales:

```bash
mysql -u root -p xisaabiye < db/migrate_sale_invoice_numbers.sql
```

For an existing database, apply the client logo migration once. Administrators can upload a PNG, JPEG, or WebP logo (up to 2 MB) when creating or editing a client. The image is stored in the application's `uploads/client-logos` folder, and only its path is stored in the database to avoid MySQL packet-size limits. Ensure the PHP process can write to the application folder. The logo is shown in that client's app branding and included in that client's invoice and report exports when available.

```bash
mysql -u root -p xisaabiye < db/migrate_client_logos.sql
```

### Accounting upgrade

For an existing database, back it up first, then apply the schema migration once and run the PHP data migration from the application directory. The data migration preserves existing balances and transactions, posts their journal entries, and can be safely rerun.

```powershell
& C:\xampp\mysql\bin\mysqldump.exe -u root -p --result-file=xisaabiye-before-accounting.sql xisaabiye
Get-Content -Raw db\migrate_accounting.sql | & C:\xampp\mysql\bin\mysql.exe -u root -p xisaabiye
& C:\xampp\php\php.exe -c C:\xampp\php\php.ini db\migrate_accounting_data.php
```

Fresh installations should import `db/schema.sql` instead; it already includes the accounting tables and fields.

Accounting uses a chart of accounts with asset, liability, equity, income, and expense classes; configurable subtypes; balanced journal entries; automatic posting of sales, purchases, expenses, party transactions, and stock adjustments; and configurable tax rates. The Reports page provides trial balance, general ledger, profit and loss, balance sheet, cash flow, aged receivables/payables, operational transactions, inventory valuation, and tax reports, with Excel and PDF export. Configure tax rates for the business's jurisdiction before assigning them to products or transactions.

Data tables throughout the app support search, relevant date and category filters, and Excel/PDF export of the rows currently matching the selected filters. Checkout and journal-entry tables remain focused on data entry.

The supplied Xisaabiye logo is shown to authenticated administrators. Client logos are shown to that client's authenticated users and in their sale, ledger, and accounting exports when available. Both logo image endpoints verify the active account and appropriate access before serving the image.

3. Set environment variables before starting PHP. On Windows with XAMPP, the default host is `localhost` and the root password is usually blank unless you changed it.

```powershell
$env:XISAABIYE_DB_HOST = 'localhost'
$env:XISAABIYE_DB_NAME = 'xisaabiye'
$env:XISAABIYE_DB_USER = 'root'
$env:XISAABIYE_DB_PASS = ''
````

4. Run the app using the XAMPP PHP runtime so the PDO MySQL extension is loaded:

```powershell
C:\xampp\php\php.exe -c C:\xampp\php\php.ini -S 127.0.0.1:8000 -t C:\path\to\xisaabiye-html
```

5. Open:

```text
http://127.0.0.1:8000/index.php
```

## Notes

The application trims DB environment values before connecting, so leading or trailing spaces in host/user/password values are ignored. If MySQL is configured with a password, set the password explicitly; otherwise leave `XISAABIYE_DB_PASS` empty and the app will connect without a password.
#   N O V E X _ v _ 1 
 
 
