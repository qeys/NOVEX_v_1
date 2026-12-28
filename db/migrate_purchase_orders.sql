SET @purchase_order_no_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'order_no'
);
SET @purchase_order_no_sql = IF(
    @purchase_order_no_exists = 0,
    'ALTER TABLE purchases ADD COLUMN order_no VARCHAR(40) NULL AFTER supplier_id',
    'SELECT 1'
);
PREPARE purchase_order_no_statement FROM @purchase_order_no_sql;
EXECUTE purchase_order_no_statement;
DEALLOCATE PREPARE purchase_order_no_statement;

SET @purchase_type_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'purchase_type'
);
SET @purchase_type_sql = IF(
    @purchase_type_exists = 0,
    'ALTER TABLE purchases ADD COLUMN purchase_type VARCHAR(20) NOT NULL DEFAULT ''Local'' AFTER purchase_date',
    'SELECT 1'
);
PREPARE purchase_type_statement FROM @purchase_type_sql;
EXECUTE purchase_type_statement;
DEALLOCATE PREPARE purchase_type_statement;

SET @purchase_destination_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'destination'
);
SET @purchase_destination_sql = IF(
    @purchase_destination_exists = 0,
    'ALTER TABLE purchases ADD COLUMN destination VARCHAR(100) NOT NULL DEFAULT ''Store'' AFTER purchase_type',
    'SELECT 1'
);
PREPARE purchase_destination_statement FROM @purchase_destination_sql;
EXECUTE purchase_destination_statement;
DEALLOCATE PREPARE purchase_destination_statement;

SET @purchase_remarks_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'remarks'
);
SET @purchase_remarks_sql = IF(
    @purchase_remarks_exists = 0,
    'ALTER TABLE purchases ADD COLUMN remarks VARCHAR(500) NULL AFTER destination',
    'SELECT 1'
);
PREPARE purchase_remarks_statement FROM @purchase_remarks_sql;
EXECUTE purchase_remarks_statement;
DEALLOCATE PREPARE purchase_remarks_statement;

CREATE TABLE IF NOT EXISTS purchase_order_sequences (
    shop_id INT PRIMARY KEY,
    next_number BIGINT NOT NULL DEFAULT 1,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);
INSERT IGNORE INTO purchase_order_sequences (shop_id, next_number)
SELECT id, 1 FROM shops;

SET @purchase_order_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND INDEX_NAME = 'purchase_order_shop_order_idx'
);
SET @purchase_order_index_sql = IF(
    @purchase_order_index_exists = 0,
    'ALTER TABLE purchases ADD KEY purchase_order_shop_order_idx (shop_id, order_no)',
    'SELECT 1'
);
PREPARE purchase_order_index_statement FROM @purchase_order_index_sql;
EXECUTE purchase_order_index_statement;
DEALLOCATE PREPARE purchase_order_index_statement;

SET @purchase_order_unique_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND INDEX_NAME = 'unique_purchase_order_per_shop'
      AND NON_UNIQUE = 0
);
SET @purchase_order_drop_index_sql = IF(
    @purchase_order_unique_index_exists > 0,
    'ALTER TABLE purchases DROP INDEX unique_purchase_order_per_shop',
    'SELECT 1'
);
PREPARE purchase_order_drop_index_statement FROM @purchase_order_drop_index_sql;
EXECUTE purchase_order_drop_index_statement;
DEALLOCATE PREPARE purchase_order_drop_index_statement;
