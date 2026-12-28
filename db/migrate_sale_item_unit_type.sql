SET @sale_item_unit_type_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sale_items'
      AND COLUMN_NAME = 'unit_type'
);
SET @sale_item_unit_type_sql = IF(
    @sale_item_unit_type_exists = 0,
    'ALTER TABLE sale_items ADD COLUMN unit_type VARCHAR(10) NOT NULL DEFAULT ''PCS'' AFTER qty',
    'SELECT 1'
);
PREPARE sale_item_unit_type_statement FROM @sale_item_unit_type_sql;
EXECUTE sale_item_unit_type_statement;
DEALLOCATE PREPARE sale_item_unit_type_statement;
