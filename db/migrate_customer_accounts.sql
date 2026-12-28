SET @customer_shop_id_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'customers'
      AND INDEX_NAME = 'customers_shop_id_id'
);
SET @customer_shop_id_index_sql = IF(
    @customer_shop_id_index_exists = 0,
    'ALTER TABLE customers ADD UNIQUE KEY customers_shop_id_id (shop_id, id)',
    'SELECT 1'
);
PREPARE customer_accounts_statement FROM @customer_shop_id_index_sql;
EXECUTE customer_accounts_statement;
DEALLOCATE PREPARE customer_accounts_statement;

SET @online_order_customer_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'online_orders'
      AND COLUMN_NAME = 'customer_id'
);
SET @online_order_customer_sql = IF(
    @online_order_customer_exists = 0,
    'ALTER TABLE online_orders ADD COLUMN customer_id INT NULL AFTER shop_id',
    'SELECT 1'
);
PREPARE customer_accounts_statement FROM @online_order_customer_sql;
EXECUTE customer_accounts_statement;
DEALLOCATE PREPARE customer_accounts_statement;

SET @online_order_customer_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'online_orders'
      AND INDEX_NAME = 'online_orders_shop_customer_status'
);
SET @online_order_customer_index_sql = IF(
    @online_order_customer_index_exists = 0,
    'ALTER TABLE online_orders ADD KEY online_orders_shop_customer_status (shop_id, customer_id, status, created_at)',
    'SELECT 1'
);
PREPARE customer_accounts_statement FROM @online_order_customer_index_sql;
EXECUTE customer_accounts_statement;
DEALLOCATE PREPARE customer_accounts_statement;

SET @online_order_customer_fk_exists = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = DATABASE()
      AND TABLE_NAME = 'online_orders'
      AND CONSTRAINT_NAME = 'online_orders_customer_fk'
      AND CONSTRAINT_TYPE = 'FOREIGN KEY'
);
SET @online_order_customer_fk_sql = IF(
    @online_order_customer_fk_exists = 0,
    'ALTER TABLE online_orders ADD CONSTRAINT online_orders_customer_fk FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE SET NULL',
    'SELECT 1'
);
PREPARE customer_accounts_statement FROM @online_order_customer_fk_sql;
EXECUTE customer_accounts_statement;
DEALLOCATE PREPARE customer_accounts_statement;

CREATE TABLE IF NOT EXISTS customer_accounts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    customer_id INT NOT NULL,
    phone_login VARCHAR(32) NOT NULL,
    email VARCHAR(190) NULL,
    password_hash VARCHAR(255) NOT NULL,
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
