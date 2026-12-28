SET @customer_session_version_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'customer_accounts'
      AND COLUMN_NAME = 'session_version'
);
SET @customer_session_version_sql = IF(
    @customer_session_version_exists = 0,
    'ALTER TABLE customer_accounts ADD COLUMN session_version INT UNSIGNED NOT NULL DEFAULT 1 AFTER password_hash',
    'SELECT 1'
);
PREPARE ecommerce_performance_statement FROM @customer_session_version_sql;
EXECUTE ecommerce_performance_statement;
DEALLOCATE PREPARE ecommerce_performance_statement;

SET @products_storefront_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND INDEX_NAME = 'products_storefront_lookup'
);
SET @products_storefront_index_sql = IF(
    @products_storefront_index_exists = 0,
    'ALTER TABLE products ADD KEY products_storefront_lookup (shop_id, store_visible, qty)',
    'SELECT 1'
);
PREPARE ecommerce_performance_statement FROM @products_storefront_index_sql;
EXECUTE ecommerce_performance_statement;
DEALLOCATE PREPARE ecommerce_performance_statement;

SET @sales_shop_storefront_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sales'
      AND INDEX_NAME = 'sales_shop_storefront'
);
SET @sales_shop_storefront_index_sql = IF(
    @sales_shop_storefront_index_exists = 0,
    'ALTER TABLE sales ADD KEY sales_shop_storefront (shop_id, id)',
    'SELECT 1'
);
PREPARE ecommerce_performance_statement FROM @sales_shop_storefront_index_sql;
EXECUTE ecommerce_performance_statement;
DEALLOCATE PREPARE ecommerce_performance_statement;

SET @sale_items_storefront_rank_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'sale_items'
      AND INDEX_NAME = 'sale_items_storefront_rank'
);
SET @sale_items_storefront_rank_index_sql = IF(
    @sale_items_storefront_rank_index_exists = 0,
    'ALTER TABLE sale_items ADD KEY sale_items_storefront_rank (sale_id, product_id, qty)',
    'SELECT 1'
);
PREPARE ecommerce_performance_statement FROM @sale_items_storefront_rank_index_sql;
EXECUTE ecommerce_performance_statement;
DEALLOCATE PREPARE ecommerce_performance_statement;
