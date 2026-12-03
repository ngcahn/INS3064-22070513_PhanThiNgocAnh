
-- Week 04 Exercise 2: Product Database

CREATE DATABASE product_database;
USE product_database;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100) NOT NULL,
    product_code VARCHAR(30) UNIQUE NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    category_id INT,
    FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
);

INSERT INTO categories (category_name) VALUES
('Electronics'),
('Books'),
('Stationery');

INSERT INTO products
(product_name, product_code, price, stock_quantity, category_id)
VALUES
('Laptop', 'P001', 15000000, 10, 1),
('Database Systems', 'P002', 250000, 25, 2),
('Notebook', 'P003', 30000, 100, 3);

SELECT * FROM categories;
SELECT * FROM products;
