SET @shop_active_column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shops'
      AND COLUMN_NAME = 'is_active'
);

SET @shop_active_migration = IF(
    @shop_active_column_exists = 0,
    'ALTER TABLE shops ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER status',
    'SELECT 1'
);

PREPARE shop_active_statement FROM @shop_active_migration;
EXECUTE shop_active_statement;
DEALLOCATE PREPARE shop_active_statement;

SET @shop_starts_at_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shops'
      AND COLUMN_NAME = 'starts_at'
);

SET @shop_starts_at_migration = IF(
    @shop_starts_at_exists = 0,
    'ALTER TABLE shops ADD COLUMN starts_at DATETIME NULL AFTER is_active',
    'SELECT 1'
);

PREPARE shop_starts_at_statement FROM @shop_starts_at_migration;
EXECUTE shop_starts_at_statement;
DEALLOCATE PREPARE shop_starts_at_statement;

SET @shop_ends_at_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shops'
      AND COLUMN_NAME = 'ends_at'
);

SET @shop_ends_at_migration = IF(
    @shop_ends_at_exists = 0,
    'ALTER TABLE shops ADD COLUMN ends_at DATETIME NULL AFTER starts_at',
    'SELECT 1'
);

PREPARE shop_ends_at_statement FROM @shop_ends_at_migration;
EXECUTE shop_ends_at_statement;
DEALLOCATE PREPARE shop_ends_at_statement;
