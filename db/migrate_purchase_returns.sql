CREATE TABLE IF NOT EXISTS purchase_returns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    supplier_id INT NOT NULL,
    return_no VARCHAR(40) NOT NULL,
    source_order_no VARCHAR(40) NULL,
    return_date DATE NOT NULL,
    reason VARCHAR(120) NOT NULL,
    remarks VARCHAR(500) NULL,
    total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_purchase_return_no (shop_id, return_no),
    KEY purchase_return_shop_date (shop_id, return_date, id),
    KEY purchase_return_supplier_date (shop_id, supplier_id, return_date),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS purchase_return_items (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    return_id INT NOT NULL,
    purchase_id INT NULL,
    product_id INT NOT NULL,
    qty INT UNSIGNED NOT NULL,
    unit_cost DECIMAL(16,6) NOT NULL,
    inventory_amount DECIMAL(12,2) NOT NULL,
    tax_id INT NULL,
    tax_account_id INT NULL,
    tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY purchase_return_item_purchase (purchase_id),
    KEY purchase_return_item_product (product_id),
    FOREIGN KEY (return_id) REFERENCES purchase_returns(id) ON DELETE CASCADE,
    FOREIGN KEY (purchase_id) REFERENCES purchases(id) ON DELETE RESTRICT,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT,
    FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL,
    FOREIGN KEY (tax_account_id) REFERENCES accounts(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS purchase_return_sequences (
    shop_id INT PRIMARY KEY,
    next_number BIGINT NOT NULL DEFAULT 1,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);
