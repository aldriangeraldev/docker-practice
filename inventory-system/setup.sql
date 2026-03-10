-- ============================================
--  InvenTrack — Database Setup
--  Run this once in phpMyAdmin > SQL tab
-- ============================================

CREATE DATABASE IF NOT EXISTS inventory_db CHARACTER SET utf8 COLLATE utf8_general_ci;
USE inventory_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    username   VARCHAR(50)   NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    role       ENUM('admin','staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)   NOT NULL,
    category   VARCHAR(50)    NOT NULL,
    quantity   INT            NOT NULL DEFAULT 0,
    price      DECIMAL(10,2)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default users
-- admin / admin123
INSERT INTO users (name, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Staff User',    'staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff');
-- Both use password: admin123 (change after first login!)

-- Sample products
INSERT INTO products (name, category, quantity, price) VALUES
('Office Chair',         'Furniture',    15,  149.99),
('Standing Desk',        'Furniture',     8,  349.00),
('Mechanical Keyboard',  'Electronics',  25,   89.99),
('27" Monitor',          'Electronics',  10,  299.99),
('Webcam HD 1080p',      'Electronics',   0,   59.99),
('Notebook (pack of 5)', 'Stationery',  100,    4.99),
('Ballpen Box',          'Stationery',    5,    8.50),
('USB Hub 7-port',       'Electronics',   3,   34.99),
('Whiteboard A1',        'Furniture',     2,   79.00),
('Printer Paper (ream)', 'Stationery',   50,   12.99);
