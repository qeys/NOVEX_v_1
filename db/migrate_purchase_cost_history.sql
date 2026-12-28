SET @purchase_previous_cost_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND COLUMN_NAME = 'previous_cost'
);
SET @purchase_previous_cost_sql = IF(
    @purchase_previous_cost_exists = 0,
    'ALTER TABLE purchases ADD COLUMN previous_cost DECIMAL(16,6) NULL AFTER inventory_cost',
    'SELECT 1'
);
PREPARE purchase_previous_cost_statement FROM @purchase_previous_cost_sql;
EXECUTE purchase_previous_cost_statement;
DEALLOCATE PREPARE purchase_previous_cost_statement;

SET @purchase_product_history_index_exists = (
    SELECT COUNT(*)
    FROM information_schema.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'purchases'
      AND INDEX_NAME = 'purchase_product_history_idx'
);
SET @purchase_product_history_index_sql = IF(
    @purchase_product_history_index_exists = 0,
    'CREATE INDEX purchase_product_history_idx ON purchases (shop_id, product_id, id)',
    'SELECT 1'
);
PREPARE purchase_product_history_index_statement FROM @purchase_product_history_index_sql;
EXECUTE purchase_product_history_index_statement;
DEALLOCATE PREPARE purchase_product_history_index_statement;

CREATE TEMPORARY TABLE purchase_previous_cost_backfill AS
SELECT current_purchase.id AS purchase_id,
       COALESCE(prior_purchase.inventory_cost, prior_purchase.unit_cost) AS previous_cost
FROM purchases current_purchase
JOIN purchases prior_purchase
  ON prior_purchase.id = (
      SELECT MAX(candidate.id)
      FROM purchases candidate
      WHERE candidate.shop_id = current_purchase.shop_id
        AND candidate.product_id = current_purchase.product_id
        AND candidate.id < current_purchase.id
  )
WHERE current_purchase.previous_cost IS NULL;

UPDATE purchases current_purchase
JOIN purchase_previous_cost_backfill backfill
  ON backfill.purchase_id = current_purchase.id
SET current_purchase.previous_cost = backfill.previous_cost
WHERE current_purchase.previous_cost IS NULL;

DROP TEMPORARY TABLE purchase_previous_cost_backfill;
