CREATE DATABASE IF NOT EXISTS product_mvc_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE product_mvc_db;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price) VALUES
('Laptop', 15000000),
('Keyboard', 500000),
('Mouse', 250000),
('Monitor', 3500000);
