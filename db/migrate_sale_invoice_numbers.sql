SET @sales_invoice_no_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sales'
      AND COLUMN_NAME = 'invoice_no'
);
SET @sales_invoice_no_sql = IF(
    @sales_invoice_no_exists = 0,
    'ALTER TABLE sales ADD COLUMN invoice_no VARCHAR(40) NULL AFTER customer_id',
    'SELECT 1'
);
PREPARE sales_invoice_no_statement FROM @sales_invoice_no_sql;
EXECUTE sales_invoice_no_statement;
DEALLOCATE PREPARE sales_invoice_no_statement;

SET @sales_sale_date_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sales'
      AND COLUMN_NAME = 'sale_date'
);
SET @sales_sale_date_sql = IF(
    @sales_sale_date_exists = 0,
    'ALTER TABLE sales ADD COLUMN sale_date DATE NULL AFTER invoice_no',
    'SELECT 1'
);
PREPARE sales_sale_date_statement FROM @sales_sale_date_sql;
EXECUTE sales_sale_date_statement;
DEALLOCATE PREPARE sales_sale_date_statement;

CREATE TABLE IF NOT EXISTS sale_invoice_sequences (
    shop_id INT PRIMARY KEY,
    next_number BIGINT NOT NULL DEFAULT 23412,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);
INSERT IGNORE INTO sale_invoice_sequences (shop_id, next_number)
SELECT id, 23412 FROM shops;

SET @sale_invoice_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sales'
      AND INDEX_NAME = 'unique_sale_invoice_per_shop'
);
SET @sale_invoice_index_sql = IF(
    @sale_invoice_index_exists = 0,
    'ALTER TABLE sales ADD UNIQUE KEY unique_sale_invoice_per_shop (shop_id, invoice_no)',
    'SELECT 1'
);
PREPARE sale_invoice_index_statement FROM @sale_invoice_index_sql;
EXECUTE sale_invoice_index_statement;
DEALLOCATE PREPARE sale_invoice_index_statement;
