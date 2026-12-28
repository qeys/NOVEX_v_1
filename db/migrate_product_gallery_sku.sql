SET @product_sku_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND COLUMN_NAME = 'sku'
);
SET @product_sku_sql = IF(
    @product_sku_exists = 0,
    'ALTER TABLE products ADD COLUMN sku VARCHAR(80) NULL AFTER barcode',
    'SELECT 1'
);
PREPARE product_sku_statement FROM @product_sku_sql;
EXECUTE product_sku_statement;
DEALLOCATE PREPARE product_sku_statement;

UPDATE products SET sku = barcode WHERE sku IS NULL OR sku = '';

SET @product_sku_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'products'
      AND INDEX_NAME = 'unique_sku_per_shop'
);
SET @product_sku_index_sql = IF(
    @product_sku_index_exists = 0,
    'ALTER TABLE products ADD UNIQUE KEY unique_sku_per_shop (shop_id, sku)',
    'SELECT 1'
);
PREPARE product_sku_index_statement FROM @product_sku_index_sql;
EXECUTE product_sku_index_statement;
DEALLOCATE PREPARE product_sku_index_statement;

CREATE TABLE IF NOT EXISTS product_images (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_product_image_path (product_id, image_path),
    KEY product_images_shop_product (shop_id, product_id, id),
    CONSTRAINT product_images_shop_fk FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    CONSTRAINT product_images_product_fk FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO product_images (shop_id, product_id, image_path)
SELECT p.shop_id, p.id, p.image_path
FROM products p
WHERE p.image_path IS NOT NULL
  AND p.image_path <> ''
  AND NOT EXISTS (
      SELECT 1
      FROM product_images pi
      WHERE pi.product_id = p.id AND pi.image_path = p.image_path
  );
