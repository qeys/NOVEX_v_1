SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'description') = 0,
    'ALTER TABLE products ADD COLUMN description TEXT NULL',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'image_path') = 0,
    'ALTER TABLE products ADD COLUMN image_path VARCHAR(255) NULL',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'sale_price') = 0,
    'ALTER TABLE products ADD COLUMN sale_price DECIMAL(16,6) NULL',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'size_options') = 0,
    'ALTER TABLE products ADD COLUMN size_options VARCHAR(500) NULL',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'color_options') = 0,
    'ALTER TABLE products ADD COLUMN color_options VARCHAR(500) NULL',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'is_featured') = 0,
    'ALTER TABLE products ADD COLUMN is_featured TINYINT(1) NOT NULL DEFAULT 0',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'products' AND COLUMN_NAME = 'store_visible') = 0,
    'ALTER TABLE products ADD COLUMN store_visible TINYINT(1) NOT NULL DEFAULT 1',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'online_orders' AND COLUMN_NAME = 'discount_amount') = 0,
    'ALTER TABLE online_orders ADD COLUMN discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER tax_total',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'online_orders' AND COLUMN_NAME = 'coupon_id') = 0,
    'ALTER TABLE online_orders ADD COLUMN coupon_id BIGINT NULL AFTER discount_amount',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'online_orders' AND COLUMN_NAME = 'coupon_code') = 0,
    'ALTER TABLE online_orders ADD COLUMN coupon_code VARCHAR(40) NULL AFTER coupon_id',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

SET @storefront_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'online_order_items' AND COLUMN_NAME = 'variant_options') = 0,
    'ALTER TABLE online_order_items ADD COLUMN variant_options VARCHAR(255) NULL AFTER unit_price',
    'SELECT 1'
);
PREPARE storefront_statement FROM @storefront_column_sql;
EXECUTE storefront_statement;
DEALLOCATE PREPARE storefront_statement;

CREATE TABLE IF NOT EXISTS storefront_settings (
    shop_id INT PRIMARY KEY,
    hero_title VARCHAR(120) NOT NULL DEFAULT 'Find something you’ll love.',
    hero_description VARCHAR(500) NOT NULL DEFAULT 'Browse our products, order in a few simple steps, and follow your order from confirmation to delivery.',
    accent_color CHAR(7) NOT NULL DEFAULT '#126c68',
    delivery_enabled TINYINT(1) NOT NULL DEFAULT 1,
    pickup_enabled TINYINT(1) NOT NULL DEFAULT 1,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS store_coupons (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    code VARCHAR(40) NOT NULL,
    discount_type ENUM('percent', 'fixed') NOT NULL,
    discount_value DECIMAL(12,2) NOT NULL,
    starts_at DATETIME NULL,
    ends_at DATETIME NULL,
    max_redemptions INT NULL,
    redemption_count INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_store_coupon_code (shop_id, code),
    KEY store_coupon_active (shop_id, is_active, starts_at, ends_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);
