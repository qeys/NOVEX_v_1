SET @sales_payment_number_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sales'
      AND COLUMN_NAME = 'payment_number'
);
SET @sales_payment_number_sql = IF(
    @sales_payment_number_exists = 0,
    'ALTER TABLE sales ADD COLUMN payment_number VARCHAR(40) NULL AFTER payment_method',
    'SELECT 1'
);
PREPARE sales_payment_number_statement FROM @sales_payment_number_sql;
EXECUTE sales_payment_number_statement;
DEALLOCATE PREPARE sales_payment_number_statement;
