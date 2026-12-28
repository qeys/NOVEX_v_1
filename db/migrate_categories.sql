CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(80) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_category_per_shop (shop_id, name),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

INSERT INTO categories (shop_id, name)
SELECT DISTINCT shop_id, TRIM(category)
FROM products
WHERE TRIM(category) <> ''
ON DUPLICATE KEY UPDATE name = VALUES(name);
