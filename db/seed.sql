USE xisaabiye;

INSERT INTO shops (name, owner_name, phone, status) VALUES
('Barwaaqo Mini Market', 'Ahmed Ali', '0610000000', 'Approved'),
('Hodan Grocery', 'Amina Hassan', '0611111111', 'Pending'),
('Banaadir Store', 'Yusuf Omar', '0612222222', 'Approved')
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO suppliers (shop_id, name, phone, balance) VALUES
(1, 'Somali Wholesale', '0613000000', 0.00)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO customers (shop_id, name, phone, debt) VALUES
(1, 'Hodan Mohamed', '0614000000', 0.00)
ON DUPLICATE KEY UPDATE name = VALUES(name);

INSERT INTO employees (shop_id, name, role, salary) VALUES
(1, 'Ali Hassan', 'Cashier', 250.00)
ON DUPLICATE KEY UPDATE role = VALUES(role);

INSERT INTO products (shop_id, barcode, name, category, cost, price, qty, min_stock) VALUES
(1, '100001', 'Rice 5kg', 'Food', 7.00, 10.00, 40, 10),
(1, '100002', 'Milk 1L', 'Dairy', 1.00, 1.50, 80, 20),
(1, '100003', 'Sugar 1kg', 'Food', 1.20, 1.80, 9, 15),
(3, '300001', 'Cooking Oil 1L', 'Food', 2.00, 3.00, 45, 10)
ON DUPLICATE KEY UPDATE name = VALUES(name), price = VALUES(price), qty = VALUES(qty);

INSERT INTO categories (shop_id, name)
SELECT DISTINCT shop_id, TRIM(category)
FROM products
WHERE TRIM(category) <> ''
ON DUPLICATE KEY UPDATE name = VALUES(name);
