SET @purchase_invoice_no_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'invoice_no'
);
SET @purchase_invoice_no_sql = IF(
    @purchase_invoice_no_exists = 0,
    'ALTER TABLE purchases ADD COLUMN invoice_no VARCHAR(100) NULL AFTER supplier_id',
    'SELECT 1'
);
PREPARE purchase_invoice_no_statement FROM @purchase_invoice_no_sql;
EXECUTE purchase_invoice_no_statement;
DEALLOCATE PREPARE purchase_invoice_no_statement;

SET @purchase_date_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'purchase_date'
);
SET @purchase_date_sql = IF(
    @purchase_date_exists = 0,
    'ALTER TABLE purchases ADD COLUMN purchase_date DATE NULL AFTER invoice_no',
    'SELECT 1'
);
PREPARE purchase_date_statement FROM @purchase_date_sql;
EXECUTE purchase_date_statement;
DEALLOCATE PREPARE purchase_date_statement;

UPDATE purchases
SET purchase_date = DATE(purchased_at)
WHERE purchase_date IS NULL;

SET @purchase_payment_terms_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchases' AND COLUMN_NAME = 'payment_terms'
);
SET @purchase_payment_terms_sql = IF(
    @purchase_payment_terms_exists = 0,
    'ALTER TABLE purchases ADD COLUMN payment_terms VARCHAR(100) NULL AFTER purchase_date',
    'SELECT 1'
);
PREPARE purchase_payment_terms_statement FROM @purchase_payment_terms_sql;
EXECUTE purchase_payment_terms_statement;
DEALLOCATE PREPARE purchase_payment_terms_statement;

SET @purchase_due_date_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchases' AND COLUMN_NAME = 'due_date'
);
SET @purchase_due_date_sql = IF(
    @purchase_due_date_exists = 0,
    'ALTER TABLE purchases ADD COLUMN due_date DATE NULL AFTER payment_terms',
    'SELECT 1'
);
PREPARE purchase_due_date_statement FROM @purchase_due_date_sql;
EXECUTE purchase_due_date_statement;
DEALLOCATE PREPARE purchase_due_date_statement;

SET @purchase_discount_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchases' AND COLUMN_NAME = 'discount_amount'
);
SET @purchase_discount_sql = IF(
    @purchase_discount_exists = 0,
    'ALTER TABLE purchases ADD COLUMN discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER due_date',
    'SELECT 1'
);
PREPARE purchase_discount_statement FROM @purchase_discount_sql;
EXECUTE purchase_discount_statement;
DEALLOCATE PREPARE purchase_discount_statement;

SET @purchase_shipping_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchases' AND COLUMN_NAME = 'shipping_cost'
);
SET @purchase_shipping_sql = IF(
    @purchase_shipping_exists = 0,
    'ALTER TABLE purchases ADD COLUMN shipping_cost DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER discount_amount',
    'SELECT 1'
);
PREPARE purchase_shipping_statement FROM @purchase_shipping_sql;
EXECUTE purchase_shipping_statement;
DEALLOCATE PREPARE purchase_shipping_statement;

SET @purchase_attachment_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchases' AND COLUMN_NAME = 'attachment_path'
);
SET @purchase_attachment_sql = IF(
    @purchase_attachment_exists = 0,
    'ALTER TABLE purchases ADD COLUMN attachment_path VARCHAR(255) NULL AFTER shipping_cost',
    'SELECT 1'
);
PREPARE purchase_attachment_statement FROM @purchase_attachment_sql;
EXECUTE purchase_attachment_statement;
DEALLOCATE PREPARE purchase_attachment_statement;

SET @purchase_inventory_cost_exists = (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'purchases' AND COLUMN_NAME = 'inventory_cost'
);
SET @purchase_inventory_cost_sql = IF(
    @purchase_inventory_cost_exists = 0,
    'ALTER TABLE purchases ADD COLUMN inventory_cost DECIMAL(12,4) NULL AFTER unit_cost',
    'SELECT 1'
);
PREPARE purchase_inventory_cost_statement FROM @purchase_inventory_cost_sql;
EXECUTE purchase_inventory_cost_statement;
DEALLOCATE PREPARE purchase_inventory_cost_statement;

UPDATE purchases
SET inventory_cost = unit_cost
WHERE inventory_cost IS NULL;
