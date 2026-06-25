-- BrewTrack Database Schema
-- Run: mysql -u root < database/schema.sql

CREATE DATABASE IF NOT EXISTS brewtrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE brewtrack;

DROP TABLE IF EXISTS audit_logs;
DROP TABLE IF EXISTS waste_records;
DROP TABLE IF EXISTS stock_deductions;
DROP TABLE IF EXISTS stock_logs;
DROP TABLE IF EXISTS inventory_items;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'manager', 'staff') NOT NULL DEFAULT 'staff',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE inventory_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(100) NOT NULL DEFAULT 'General',
    unit VARCHAR(50) NOT NULL DEFAULT 'pcs',
    current_quantity DECIMAL(12, 2) NOT NULL DEFAULT 0,
    minimum_threshold DECIMAL(12, 2) NOT NULL DEFAULT 0,
    unit_cost DECIMAL(12, 2) NOT NULL DEFAULT 0,
    is_archived TINYINT(1) NOT NULL DEFAULT 0,
    created_by INT UNSIGNED NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE stock_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id INT UNSIGNED NOT NULL,
    quantity_added DECIMAL(12, 2) NOT NULL,
    expiration_date DATE NOT NULL,
    notes TEXT NULL,
    logged_by INT UNSIGNED NULL,
    logged_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES inventory_items(id) ON DELETE CASCADE,
    FOREIGN KEY (logged_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE stock_deductions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id INT UNSIGNED NOT NULL,
    quantity_deducted DECIMAL(12, 2) NOT NULL,
    reason ENUM('consumed', 'manual_count', 'waste', 'damaged') NOT NULL DEFAULT 'consumed',
    notes TEXT NULL,
    deducted_by INT UNSIGNED NULL,
    deducted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES inventory_items(id) ON DELETE CASCADE,
    FOREIGN KEY (deducted_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE waste_records (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    item_id INT UNSIGNED NOT NULL,
    quantity_wasted DECIMAL(12, 2) NOT NULL,
    unit_cost DECIMAL(12, 2) NOT NULL DEFAULT 0,
    total_cost_lost DECIMAL(12, 2) NOT NULL DEFAULT 0,
    expiration_date DATE NULL,
    recorded_by INT UNSIGNED NULL,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (item_id) REFERENCES inventory_items(id) ON DELETE CASCADE,
    FOREIGN KEY (recorded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE audit_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NULL,
    action ENUM('created', 'updated', 'deleted', 'logged_shipment', 'deducted') NOT NULL,
    target_table VARCHAR(100) NOT NULL,
    target_id INT UNSIGNED NULL,
    details TEXT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_audit_user (user_id),
    INDEX idx_audit_action (action),
    INDEX idx_audit_timestamp (timestamp)
) ENGINE=InnoDB;

-- Default admin: admin@brewtrack.local / password
INSERT INTO users (name, email, password, role) VALUES
('Administrator', 'admin@brewtrack.local', '$2y$10$GFHjf8vdkVOaTpYPNWv2tu98Pc1D1h5kzAvvk.HtLUYSebm2JzOPC', 'admin'),
('Store Manager', 'manager@brewtrack.local', '$2y$10$GFHjf8vdkVOaTpYPNWv2tu98Pc1D1h5kzAvvk.HtLUYSebm2JzOPC', 'manager'),
('Staff Member', 'staff@brewtrack.local', '$2y$10$GFHjf8vdkVOaTpYPNWv2tu98Pc1D1h5kzAvvk.HtLUYSebm2JzOPC', 'staff');

-- Sample inventory
INSERT INTO inventory_items (name, category, unit, current_quantity, minimum_threshold, unit_cost, created_by) VALUES
('Whole Milk', 'Dairy', 'L', 8.00, 10.00, 2.50, 1),
('Espresso Beans', 'Coffee', 'kg', 3.50, 2.00, 18.00, 1),
('Croissants', 'Bakery', 'pcs', 24.00, 15.00, 1.20, 1),
('Vanilla Syrup', 'Syrups', 'L', 1.50, 2.00, 8.00, 1),
('Paper Cups (12oz)', 'Supplies', 'pcs', 120.00, 100.00, 0.08, 1);

INSERT INTO stock_logs (item_id, quantity_added, expiration_date, logged_by) VALUES
(1, 8.00, DATE_ADD(CURDATE(), INTERVAL 5 DAY), 1),
(2, 3.50, DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1),
(3, 24.00, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 1),
(4, 1.50, DATE_ADD(CURDATE(), INTERVAL 60 DAY), 1),
(5, 120.00, DATE_ADD(CURDATE(), INTERVAL 365 DAY), 1);

INSERT INTO waste_records (item_id, quantity_wasted, unit_cost, total_cost_lost, expiration_date, recorded_by, recorded_at) VALUES
(3, 6.00, 1.20, 7.20, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 2, DATE_SUB(NOW(), INTERVAL 5 DAY)),
(1, 2.00, 2.50, 5.00, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 3, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(4, 0.50, 8.00, 4.00, CURDATE(), 2, NOW());
