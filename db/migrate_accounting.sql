ALTER TABLE accounts
    ADD COLUMN account_category VARCHAR(30) NOT NULL DEFAULT 'asset' AFTER type,
    ADD COLUMN account_type VARCHAR(60) NOT NULL DEFAULT 'current_asset' AFTER account_category,
    ADD COLUMN system_key VARCHAR(60) NULL AFTER account_type,
    ADD COLUMN is_system TINYINT(1) NOT NULL DEFAULT 0 AFTER opening_balance,
    ADD UNIQUE KEY unique_system_key_per_shop (shop_id, system_key);

UPDATE accounts
SET account_category = CASE LOWER(type)
        WHEN 'cash' THEN 'asset'
        WHEN 'bank' THEN 'asset'
        WHEN 'asset' THEN 'asset'
        WHEN 'liability' THEN 'liability'
        WHEN 'sales' THEN 'income'
        WHEN 'income' THEN 'income'
        WHEN 'expense' THEN 'expense'
        WHEN 'operating' THEN 'expense'
        ELSE 'equity'
    END,
    account_type = CASE LOWER(type)
        WHEN 'cash' THEN 'cash'
        WHEN 'bank' THEN 'bank'
        WHEN 'asset' THEN 'current_asset'
        WHEN 'liability' THEN 'current_liability'
        WHEN 'sales' THEN 'revenue'
        WHEN 'income' THEN 'other_income'
        WHEN 'expense' THEN 'expense'
        WHEN 'operating' THEN 'expense'
        ELSE 'equity'
    END;

ALTER TABLE products ADD COLUMN tax_id INT NULL AFTER price;
ALTER TABLE purchases
    ADD COLUMN tax_id INT NULL AFTER payment_method,
    ADD COLUMN tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER tax_id;
ALTER TABLE sale_items
    ADD COLUMN tax_id INT NULL AFTER line_total,
    ADD COLUMN tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER tax_id;
ALTER TABLE expenses
    ADD COLUMN tax_id INT NULL AFTER amount,
    ADD COLUMN tax_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER tax_id;
ALTER TABLE account_entries ADD COLUMN migrated_journal_id BIGINT NULL;
ALTER TABLE account_entries ADD UNIQUE KEY unique_migrated_journal (migrated_journal_id);

CREATE TABLE taxes (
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

CREATE TABLE journal_entries (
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

CREATE TABLE journal_lines (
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

CREATE TABLE journal_reconciliations (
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

ALTER TABLE products ADD CONSTRAINT fk_products_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;
ALTER TABLE purchases ADD CONSTRAINT fk_purchases_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;
ALTER TABLE sale_items ADD CONSTRAINT fk_sale_items_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;
ALTER TABLE expenses ADD CONSTRAINT fk_expenses_tax FOREIGN KEY (tax_id) REFERENCES taxes(id) ON DELETE SET NULL;
