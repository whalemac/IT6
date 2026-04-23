-- ============================================================
-- Fritz Chicken Sales Cashier System
-- Database: fritz_chicken_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS fritz_chicken_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE fritz_chicken_db;

-- ------------------------------------------------------------
-- TABLE: employees
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS employees (
  employee_id   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  first_name    VARCHAR(100)    NOT NULL,
  last_name     VARCHAR(100)    NOT NULL,
  username      VARCHAR(80)     NOT NULL UNIQUE,
  password      VARCHAR(255)    NOT NULL,
  role          ENUM('cashier','admin') NOT NULL DEFAULT 'cashier',
  created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (employee_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLE: products
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
  product_id    INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  product_name  VARCHAR(150)    NOT NULL,
  category      VARCHAR(100)    NOT NULL DEFAULT 'Chicken',
  selling_price DECIMAL(10,2)   NOT NULL,
  unit          VARCHAR(50)     NOT NULL DEFAULT 'piece',
  is_active     TINYINT(1)      NOT NULL DEFAULT 1,
  PRIMARY KEY (product_id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLE: orders
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
  order_id        INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  employee_id     INT UNSIGNED    NOT NULL,
  total_amount    DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  payment_amount  DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  change_amount   DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  order_date      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
  status          ENUM('completed','voided') NOT NULL DEFAULT 'completed',
  PRIMARY KEY (order_id),
  CONSTRAINT fk_orders_employee
    FOREIGN KEY (employee_id) REFERENCES employees(employee_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLE: order_items
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
  orderitem_id  INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  order_id      INT UNSIGNED    NOT NULL,
  product_id    INT UNSIGNED    NOT NULL,
  quantity      INT UNSIGNED    NOT NULL DEFAULT 1,
  unit_price    DECIMAL(10,2)   NOT NULL,
  total_price   DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
  PRIMARY KEY (orderitem_id),
  CONSTRAINT fk_items_order
    FOREIGN KEY (order_id) REFERENCES orders(order_id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_items_product
    FOREIGN KEY (product_id) REFERENCES products(product_id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLE: inventory
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS inventory (
  inventory_id  INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  product_id    INT UNSIGNED    NOT NULL UNIQUE,
  current_stock INT UNSIGNED    NOT NULL DEFAULT 0,
  reorder_level INT UNSIGNED    NOT NULL DEFAULT 10,
  last_updated  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP
                                ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (inventory_id),
  CONSTRAINT fk_inventory_product
    FOREIGN KEY (product_id) REFERENCES products(product_id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- TRIGGER 1: calculate_total_price
-- Before inserting an order_item, auto-calculate total_price
-- ============================================================
DROP TRIGGER IF EXISTS calculate_total_price;
DELIMITER $$
CREATE TRIGGER calculate_total_price
  BEFORE INSERT ON order_items
  FOR EACH ROW
BEGIN
  SET NEW.total_price = NEW.quantity * NEW.unit_price;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER 2: update_order_total_amount
-- After inserting an order_item, recalculate orders.total_amount
-- ============================================================
DROP TRIGGER IF EXISTS update_order_total_amount;
DELIMITER $$
CREATE TRIGGER update_order_total_amount
  AFTER INSERT ON order_items
  FOR EACH ROW
BEGIN
  UPDATE orders
     SET total_amount = (
           SELECT COALESCE(SUM(total_price), 0)
             FROM order_items
            WHERE order_id = NEW.order_id
         )
   WHERE order_id = NEW.order_id;
END$$
DELIMITER ;

-- ============================================================
-- TRIGGER 3: update_inventory_after_sale
-- After inserting an order_item, deduct stock from inventory
-- ============================================================
DROP TRIGGER IF EXISTS update_inventory_after_sale;
DELIMITER $$
CREATE TRIGGER update_inventory_after_sale
  AFTER INSERT ON order_items
  FOR EACH ROW
BEGIN
  UPDATE inventory
     SET current_stock = IF(current_stock >= NEW.quantity,
                            current_stock - NEW.quantity, 0)
   WHERE product_id = NEW.product_id;
END$$
DELIMITER ;

-- ============================================================
-- SEED DATA
-- ============================================================

Employees
Plain-text passwords (for reference only):
   admin1     → admin123
   cashier1   → password123
-- Passwords (plain text for reference):
--   admin1    → admin123
--   cashier1  → password123
--   cashier2  → password123
INSERT INTO employees (first_name, last_name, username, password, role) VALUES
  ('Fritz',  'Reyes',  'admin1',   '$2y$10$44hLD0HQCoRkZONhOGpBdeevdKkoXDYmU.n8Gohe72ySy3wrBTBdW', 'admin'),
  ('Maria',  'Santos', 'cashier1', '$2y$10$WbWTW4cYS3z45CyjxN8DruvBo0AuRGD5kTkFv0.l1Q6WhvUOvnFH6', 'cashier'),
  ('Jose',   'Garcia', 'cashier2', '$2y$10$WbWTW4cYS3z45CyjxN8DruvBo0AuRGD5kTkFv0.l1Q6WhvUOvnFH6', 'cashier');

-- Products
INSERT INTO products (product_name, category, selling_price, unit) VALUES
  ('Chicken 1pc',          'Chicken Meals',  55.00,  'piece'),
  ('Chicken 2pc',          'Chicken Meals', 100.00,  'pack'),
  ('Chicken 3pc',          'Chicken Meals', 145.00,  'pack'),
  ('Chicken 4pc',          'Chicken Meals', 185.00,  'pack'),
  ('Chicken 6pc Bucket',   'Chicken Meals', 270.00,  'bucket'),
  ('Chicken Rice Meal 1pc','Combo Meals',    75.00,  'meal'),
  ('Chicken Rice Meal 2pc','Combo Meals',   130.00,  'meal'),
  ('Solo Meal',            'Combo Meals',    89.00,  'meal'),
  ('Family Bucket 8pc',    'Chicken Meals', 350.00,  'bucket'),
  ('Fried Rice',           'Sides',          25.00,  'serving'),
  ('Coleslaw',             'Sides',          20.00,  'serving'),
  ('Soft Drink Can',       'Beverages',      35.00,  'can'),
  ('Bottled Water',        'Beverages',      15.00,  'bottle');

-- Inventory (initial stock)
INSERT INTO inventory (product_id, current_stock, reorder_level)
  SELECT product_id, 200, 20 FROM products;

-- ============================================================
-- END OF SCHEMA
-- ============================================================
