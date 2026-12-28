SET @shop_logo_mime_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shops'
      AND COLUMN_NAME = 'logo_mime'
);

SET @shop_logo_mime_migration = IF(
    @shop_logo_mime_exists = 0,
    'ALTER TABLE shops ADD COLUMN logo_mime VARCHAR(32) NULL AFTER ends_at',
    'SELECT 1'
);

PREPARE shop_logo_mime_statement FROM @shop_logo_mime_migration;
EXECUTE shop_logo_mime_statement;
DEALLOCATE PREPARE shop_logo_mime_statement;

SET @shop_logo_data_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shops'
      AND COLUMN_NAME = 'logo_data'
);

SET @shop_logo_data_migration = IF(
    @shop_logo_data_exists = 0,
    'ALTER TABLE shops ADD COLUMN logo_data MEDIUMBLOB NULL AFTER logo_mime',
    'SELECT 1'
);

PREPARE shop_logo_data_statement FROM @shop_logo_data_migration;
EXECUTE shop_logo_data_statement;
DEALLOCATE PREPARE shop_logo_data_statement;

SET @shop_logo_path_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shops'
      AND COLUMN_NAME = 'logo_path'
);

SET @shop_logo_path_migration = IF(
    @shop_logo_path_exists = 0,
    'ALTER TABLE shops ADD COLUMN logo_path VARCHAR(255) NULL AFTER logo_mime',
    'SELECT 1'
);

PREPARE shop_logo_path_statement FROM @shop_logo_path_migration;
EXECUTE shop_logo_path_statement;
DEALLOCATE PREPARE shop_logo_path_statement;
