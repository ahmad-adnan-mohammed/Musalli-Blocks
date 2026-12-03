-- musalli Blocks document and delivery module migration
-- Import into the existing musalli_blocks database AFTER taking a fresh SQL backup.
-- This migration is additive: it does not delete or rewrite production/sales history.

CREATE TABLE IF NOT EXISTS customers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  customer_code VARCHAR(30) NOT NULL UNIQUE,
  customer_name VARCHAR(160) NOT NULL,
  phone VARCHAR(40) NULL,
  address TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS customer_orders (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_no VARCHAR(40) NOT NULL UNIQUE,
  invoice_no VARCHAR(40) NOT NULL UNIQUE,
  customer_id BIGINT UNSIGNED NULL,
  customer_name VARCHAR(160) NOT NULL,
  customer_phone VARCHAR(40) NULL,
  delivery_address TEXT NULL,
  order_date DATE NOT NULL,
  status ENUM('Open','Partially Delivered','Delivered','Cancelled') NOT NULL DEFAULT 'Open',
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_orders_date(order_date),
  CONSTRAINT fk_orders_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS customer_order_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  product VARCHAR(80) NOT NULL,
  quantity_ordered INT UNSIGNED NOT NULL,
  unit_price DECIMAL(15,2) NOT NULL,
  line_total DECIMAL(15,2) NOT NULL,
  INDEX idx_order_items_order(order_id),
  CONSTRAINT fk_order_items_order FOREIGN KEY(order_id) REFERENCES customer_orders(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS customer_payments (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id BIGINT UNSIGNED NOT NULL,
  receipt_no VARCHAR(40) NOT NULL UNIQUE,
  payment_date DATE NOT NULL,
  amount DECIMAL(15,2) NOT NULL,
  payment_method VARCHAR(40) NOT NULL DEFAULT 'Cash',
  reference VARCHAR(120) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_payments_order(order_id),
  CONSTRAINT fk_customer_payments_order FOREIGN KEY(order_id) REFERENCES customer_orders(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS deliveries (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  delivery_no VARCHAR(40) NOT NULL UNIQUE,
  order_id BIGINT UNSIGNED NOT NULL,
  delivery_date DATE NOT NULL,
  vehicle_number VARCHAR(40) NULL,
  driver_name VARCHAR(120) NULL,
  received_by VARCHAR(120) NULL,
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_deliveries_order(order_id),
  CONSTRAINT fk_deliveries_order FOREIGN KEY(order_id) REFERENCES customer_orders(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS delivery_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  delivery_id BIGINT UNSIGNED NOT NULL,
  order_item_id BIGINT UNSIGNED NOT NULL,
  quantity_dispatched INT UNSIGNED NOT NULL,
  quantity_damaged INT UNSIGNED NOT NULL DEFAULT 0,
  notes TEXT NULL,
  INDEX idx_delivery_items_delivery(delivery_id),
  INDEX idx_delivery_items_order_item(order_item_id),
  CONSTRAINT fk_delivery_items_delivery FOREIGN KEY(delivery_id) REFERENCES deliveries(id) ON DELETE CASCADE,
  CONSTRAINT fk_delivery_items_order_item FOREIGN KEY(order_item_id) REFERENCES customer_order_items(id) ON DELETE RESTRICT,
  CONSTRAINT chk_delivery_damage CHECK (quantity_damaged <= quantity_dispatched)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS document_counters (
  document_type ENUM('INV','RCT','DN') NOT NULL PRIMARY KEY,
  last_number BIGINT UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT IGNORE INTO document_counters(document_type,last_number) VALUES ('INV',0),('RCT',0),('DN',0);

-- Deliberately no damaged-block column in production. Damage is recorded only in delivery_items.
