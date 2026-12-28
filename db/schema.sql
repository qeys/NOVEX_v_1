CREATE DATABASE IF NOT EXISTS xisaabiye CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE xisaabiye;

CREATE TABLE IF NOT EXISTS shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    owner_name VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NULL,
    status ENUM('Approved', 'Pending', 'Rejected') DEFAULT 'Pending',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    starts_at DATETIME NULL,
    ends_at DATETIME NULL,
    logo_mime VARCHAR(32) NULL,
    logo_path VARCHAR(255) NULL,
    logo_data MEDIUMBLOB NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NULL,
    balance DECIMAL(12,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NULL,
    debt DECIMAL(12,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY customers_shop_id_id (shop_id, id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customer_accounts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NOT NULL,
    phone_login VARCHAR(32) NOT NULL,
    email VARCHAR(190) NULL,
    password_hash VARCHAR(255) NOT NULL,
    session_version INT UNSIGNED NOT NULL DEFAULT 1,
    account_status ENUM('active', 'disabled') NOT NULL DEFAULT 'active',
    email_verified_at TIMESTAMP NULL,
    phone_verified_at TIMESTAMP NULL,
    last_login_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY customer_accounts_shop_customer (shop_id, customer_id),
    UNIQUE KEY customer_accounts_shop_phone (shop_id, phone_login),
    UNIQUE KEY customer_accounts_shop_email (shop_id, email),
    KEY customer_accounts_shop_status (shop_id, account_status),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customer_addresses (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NOT NULL,
    label VARCHAR(60) NOT NULL DEFAULT 'Home',
    recipient_name VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    address VARCHAR(1000) NOT NULL,
    is_default TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY customer_addresses_shop_customer (shop_id, customer_id, id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customer_remember_tokens (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_used_at TIMESTAMP NULL,
    UNIQUE KEY customer_remember_token_hash (token_hash),
    KEY customer_remember_shop_customer (shop_id, customer_id, expires_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS customer_auth_attempts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    action_type ENUM('login', 'password_reset', 'otp') NOT NULL,
    identifier_hash CHAR(64) NOT NULL,
    ip_hash CHAR(64) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY customer_auth_attempts_window (shop_id, action_type, identifier_hash, ip_hash, created_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    role VARCHAR(80) NOT NULL,
    salary DECIMAL(12,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    barcode VARCHAR(80) NOT NULL,
    sku VARCHAR(80) NULL,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL,
    cost DECIMAL(16,6) DEFAULT 0.000000,
    price DECIMAL(16,6) DEFAULT 0.000000,
    tax_id INT NULL,
    qty INT DEFAULT 0,
    min_stock INT DEFAULT 0,
    description TEXT NULL,
    image_path VARCHAR(255) NULL,
    sale_price DECIMAL(16,6) NULL,
    size_options VARCHAR(500) NULL,
    color_options VARCHAR(500) NULL,
    is_featured TINYINT(1) NOT NULL DEFAULT 0,
    store_visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_barcode_per_shop (shop_id, barcode),
    UNIQUE KEY unique_sku_per_shop (shop_id, sku),
    KEY products_storefront_lookup (shop_id, store_visible, qty),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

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

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(80) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_category_per_shop (shop_id, name),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    supplier_id INT NULL,
    order_no VARCHAR(40) NULL,
    invoice_no VARCHAR(100) NOT NULL,
    purchase_date DATE NOT NULL,
    purchase_type VARCHAR(20) NOT NULL DEFAULT 'Local',
    destination VARCHAR(100) NOT NULL DEFAULT 'Store',
    remarks VARCHAR(500) NULL,
    payment_terms VARCHAR(100) NULL,
    due_date DATE NULL,
    discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    shipping_cost DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    attachment_path VARCHAR(255) NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    unit_cost DECIMAL(16,6) NOT NULL,
    inventory_cost DECIMAL(16,6) NULL,
    previous_cost DECIMAL(16,6) NULL,
    total DECIMAL(12,2) NOT NULL,
    payment_method VARCHAR(40) NOT NULL DEFAULT 'Cash',
    tax_id INT NULL,
    tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    purchased_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY purchase_order_shop_order_idx (shop_id, order_no),
    KEY purchase_product_history_idx (shop_id, product_id, id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS purchase_order_sequences (
    shop_id INT PRIMARY KEY,
    next_number BIGINT NOT NULL DEFAULT 1,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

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

CREATE TABLE IF NOT EXISTS purchase_return_sequences (
    shop_id INT PRIMARY KEY,
    next_number BIGINT NOT NULL DEFAULT 1,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NULL,
    invoice_no VARCHAR(40) NULL,
    sale_date DATE NULL,
    payment_method VARCHAR(40) NOT NULL,
    payment_number VARCHAR(40) NULL,
    total DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_sale_invoice_per_shop (shop_id, invoice_no),
    KEY sales_shop_storefront (shop_id, id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS sale_invoice_sequences (
    shop_id INT PRIMARY KEY,
    next_number BIGINT NOT NULL DEFAULT 23412,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS sale_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sale_id INT NOT NULL,
    product_id INT NOT NULL,
    qty INT NOT NULL,
    unit_type VARCHAR(10) NOT NULL DEFAULT 'PCS',
    unit_price DECIMAL(16,6) NOT NULL,
    unit_cost DECIMAL(16,6) NOT NULL DEFAULT 0.000000,
    line_total DECIMAL(12,2) NOT NULL,
    tax_id INT NULL,
    tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    KEY sale_items_storefront_rank (sale_id, product_id, qty),
    FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS online_orders (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NULL,
    order_code VARCHAR(32) NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    customer_phone VARCHAR(40) NOT NULL,
    customer_email VARCHAR(190) NULL,
    fulfillment_method ENUM('delivery', 'pickup') NOT NULL,
    delivery_address VARCHAR(1000) NULL,
    payment_method ENUM('Cash', 'EVC Plus') NOT NULL DEFAULT 'Cash',
    payment_number VARCHAR(40) NULL,
    customer_note VARCHAR(500) NULL,
    status ENUM('pending', 'confirmed', 'preparing', 'ready', 'out_for_delivery', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    subtotal DECIMAL(12,2) NOT NULL,
    tax_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    discount_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    coupon_id BIGINT NULL,
    coupon_code VARCHAR(40) NULL,
    total DECIMAL(12,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_online_order_code (order_code),
    KEY online_orders_shop_status_created (shop_id, status, created_at),
    KEY online_orders_shop_customer_status (shop_id, customer_id, status, created_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS customer_security_tokens (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NULL,
    order_id BIGINT NULL,
    token_type ENUM('password_reset', 'phone_verify', 'phone_change', 'guest_order_claim') NOT NULL,
    target_value VARCHAR(190) NULL,
    token_hash CHAR(64) NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    expires_at TIMESTAMP NOT NULL,
    consumed_at TIMESTAMP NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY customer_security_token_hash (token_hash),
    KEY customer_security_token_lookup (shop_id, customer_id, token_type, expires_at),
    KEY customer_security_token_order (shop_id, order_id, token_type, expires_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES online_orders(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS online_order_items (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(150) NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(16,6) NOT NULL,
    variant_options VARCHAR(255) NULL,
    line_total DECIMAL(12,2) NOT NULL,
    tax_rate DECIMAL(7,4) NOT NULL DEFAULT 0.0000,
    tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    KEY online_order_items_order (order_id),
    FOREIGN KEY (order_id) REFERENCES online_orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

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

CREATE TABLE IF NOT EXISTS expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    description VARCHAR(200) NOT NULL,
    category VARCHAR(80) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    tax_id INT NULL,
    tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    code VARCHAR(40) NOT NULL,
    name VARCHAR(150) NOT NULL,
    type VARCHAR(50) NOT NULL,
    account_category VARCHAR(30) NOT NULL DEFAULT 'asset',
    account_type VARCHAR(60) NOT NULL DEFAULT 'current_asset',
    system_key VARCHAR(60) NULL,
    opening_balance DECIMAL(12,2) DEFAULT 0.00,
    is_system TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_code_per_shop (shop_id, code),
    UNIQUE KEY unique_system_key_per_shop (shop_id, system_key),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS taxes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    rate DECIMAL(7,4) NOT NULL DEFAULT 0.0000,
    usage_type ENUM('sales', 'purchases', 'both') NOT NULL DEFAULT 'both',
    sales_account_id INT NULL,
    purchases_account_id INT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_tax_name_per_shop (shop_id, name),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (sales_account_id) REFERENCES accounts(id) ON DELETE RESTRICT,
    FOREIGN KEY (purchases_account_id) REFERENCES accounts(id) ON DELETE RESTRICT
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

CREATE TABLE IF NOT EXISTS account_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    account_id INT NOT NULL,
    entry_type ENUM('debit', 'credit') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    description VARCHAR(200) NOT NULL,
    reference_type VARCHAR(80) NULL,
    reference_id INT NULL,
    migrated_journal_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_migrated_journal (migrated_journal_id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS journal_entries (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    journal_type VARCHAR(40) NOT NULL,
    entry_date DATE NOT NULL,
    reference VARCHAR(100) NULL,
    description VARCHAR(255) NOT NULL,
    source_type VARCHAR(40) NULL,
    source_id BIGINT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_journal_source (shop_id, source_type, source_id),
    INDEX journal_date_lookup (shop_id, entry_date, id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS journal_lines (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    journal_entry_id BIGINT NOT NULL,
    shop_id INT NOT NULL,
    account_id INT NOT NULL,
    partner_type ENUM('customer', 'supplier') NULL,
    partner_id INT NULL,
    label VARCHAR(255) NOT NULL,
    debit DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    credit DECIMAL(14,2) NOT NULL DEFAULT 0.00,
    tax_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX journal_line_account (shop_id, account_id, journal_entry_id),
    INDEX journal_line_partner (shop_id, partner_type, partner_id),
    FOREIGN KEY (journal_entry_id) REFERENCES journal_entries(id) ON DELETE CASCADE,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (account_id) REFERENCES accounts(id) ON DELETE RESTRICT,
    FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL
);

ALTER TABLE products
    ADD CONSTRAINT fk_products_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;

ALTER TABLE purchases
    ADD CONSTRAINT fk_purchases_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;

ALTER TABLE sale_items
    ADD CONSTRAINT fk_sale_items_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;

ALTER TABLE expenses
    ADD CONSTRAINT fk_expenses_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS journal_reconciliations (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    debit_line_id BIGINT NOT NULL,
    credit_line_id BIGINT NOT NULL,
    amount DECIMAL(14,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX reconciliation_shop (shop_id),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (debit_line_id) REFERENCES journal_lines(id) ON DELETE CASCADE,
    FOREIGN KEY (credit_line_id) REFERENCES journal_lines(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS party_account_entries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    party_type ENUM('customer', 'supplier') NOT NULL,
    party_id INT NOT NULL,
    entry_type ENUM('charge', 'payment') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    description VARCHAR(200) NOT NULL,
    reference_type VARCHAR(80) NULL,
    reference_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX party_account_lookup (shop_id, party_type, party_id, created_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    product_id INT NOT NULL,
    movement_type VARCHAR(60) NOT NULL,
    qty INT NOT NULL,
    note VARCHAR(200) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    employee_id INT NULL UNIQUE,
    manager_id INT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(40) NOT NULL DEFAULT 'manager',
    permissions_json TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS ai_query_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    user_id INT NULL,
    model VARCHAR(120) NOT NULL,
    prompt_text MEDIUMTEXT NOT NULL,
    output_text MEDIUMTEXT NOT NULL,
    status ENUM('success', 'failed') NOT NULL,
    latency_ms INT UNSIGNED NOT NULL DEFAULT 0,
    prompt_tokens INT UNSIGNED NOT NULL DEFAULT 0,
    completion_tokens INT UNSIGNED NOT NULL DEFAULT 0,
    cost_usd DECIMAL(14,8) NOT NULL DEFAULT 0.00000000,
    flagged TINYINT(1) NOT NULL DEFAULT 0,
    error_message VARCHAR(2000) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY ai_query_shop_created (shop_id, created_at, id),
    KEY ai_query_shop_status_created (shop_id, status, created_at),
    KEY ai_query_shop_flagged_created (shop_id, flagged, created_at),
    KEY ai_query_shop_model_created (shop_id, model, created_at),
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);
