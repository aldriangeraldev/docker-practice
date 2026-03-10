-- Run this in phpMyAdmin or MySQL to set up the database

CREATE DATABASE IF NOT EXISTS inventory_db CHARACTER SET utf8 COLLATE utf8_general_ci;

USE inventory_db;

CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)    NOT NULL,
    category    VARCHAR(50)     NOT NULL,
    quantity    INT             NOT NULL DEFAULT 0,
    price       DECIMAL(10,2)  NOT NULL,
    created_at  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
);

-- Sample data
INSERT INTO products (name, category, quantity, price) VALUES
('Office Chair',        'Furniture',    15,  149.99),
('Standing Desk',       'Furniture',    8,   349.00),
('Mechanical Keyboard', 'Electronics',  25,   89.99),
('27" Monitor',         'Electronics',  10,  299.99),
('Webcam HD 1080p',     'Electronics',  0,    59.99),
('Notebook (pack)',     'Stationery',   100,   4.99),
('Ballpen Box',         'Stationery',   5,     8.50),
('USB Hub 7-port',      'Electronics',  3,    34.99),
('Whiteboard A1',       'Furniture',    2,    79.00),
('Printer Paper (ream)','Stationery',   50,   12.99);
