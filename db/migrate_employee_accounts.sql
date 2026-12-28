ALTER TABLE users
    ADD COLUMN employee_id INT NULL UNIQUE AFTER shop_id,
    ADD COLUMN manager_id INT NULL AFTER employee_id,
    ADD CONSTRAINT fk_users_employee
        FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    ADD CONSTRAINT fk_users_manager
        FOREIGN KEY (manager_id) REFERENCES users(id) ON DELETE CASCADE;
