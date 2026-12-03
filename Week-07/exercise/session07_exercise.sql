
-- INS3064 Week 07 Exercise
-- Student: Phan Thi Ngoc Anh
-- Student ID: 22070513
-- Assignment: Advanced SQL

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db;
USE shop_db;

-- ==========================================
-- DATABASE SETUP
-- ==========================================

CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    city VARCHAR(100)
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    category_id INT,
    FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
);

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending', 'completed', 'cancelled')
        DEFAULT 'pending',
    FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id)
);

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id)
        REFERENCES orders(order_id),
    FOREIGN KEY (product_id)
        REFERENCES products(product_id)
);

-- Insert sample categories.
INSERT INTO categories (category_name) VALUES
('Electronics'),
('Books'),
('Home'),
('Clothing');

-- Insert sample customers.
INSERT INTO customers (customer_name, email, city) VALUES
('Nguyen An', 'an@example.com', 'Hanoi'),
('Tran Binh', 'binh@example.com', 'Vinh Phuc'),
('Le Chi', 'chi@example.com', 'Da Nang'),
('Pham Dung', 'dung@example.com', 'Hanoi'),
('Hoang Giang', 'giang@example.com', 'Ho Chi Minh City');

-- Insert sample products.
INSERT INTO products
(product_name, price, stock_qty, category_id)
VALUES
('Laptop', 1500.00, 10, 1),
('Smartphone', 800.00, 15, 1),
('SQL Book', 35.00, 20, 2),
('Database Guide', 45.00, 12, 2),
('Office Chair', 150.00, 8, 3),
('T-shirt', 20.00, 30, 4),
('Wireless Mouse', 25.00, 25, 1);

-- Insert sample orders.
INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2026-11-01', 'completed'),
(2, '2026-11-02', 'completed'),
(1, '2026-11-05', 'pending'),
(3, '2026-11-07', 'completed'),
(4, '2026-11-10', 'cancelled');

-- Insert sample order items.
INSERT INTO order_items
(order_id, product_id, quantity, unit_price)
VALUES
(1, 1, 1, 1500.00),
(1, 3, 2, 35.00),
(2, 2, 1, 800.00),
(2, 6, 3, 20.00),
(3, 4, 1, 45.00),
(4, 5, 2, 150.00),
(5, 7, 1, 25.00);

-- Check database tables and sample data.
SHOW TABLES;

SELECT * FROM customers;
SELECT * FROM categories;
SELECT * FROM products;
SELECT * FROM orders;
SELECT * FROM order_items;


-- ==========================================
-- EXERCISE A: JOINS
-- ==========================================

-- 1. INNER JOIN: Display products with category names.
SELECT
    p.product_id,
    p.product_name,
    p.price,
    c.category_name
FROM products p
INNER JOIN categories c
    ON p.category_id = c.category_id;

-- 2. LEFT JOIN: Display all customers and their orders.
SELECT
    c.customer_id,
    c.customer_name,
    o.order_id,
    o.order_date,
    o.status
FROM customers c
LEFT JOIN orders o
    ON c.customer_id = o.customer_id;

-- 3. RIGHT JOIN: Display all categories and their products.
SELECT
    c.category_name,
    p.product_name,
    p.price
FROM products p
RIGHT JOIN categories c
    ON p.category_id = c.category_id;

-- 4. Display order details with customer and product names.
SELECT
    o.order_id,
    c.customer_name,
    p.product_name,
    oi.quantity,
    oi.unit_price,
    oi.quantity * oi.unit_price AS subtotal
FROM orders o
INNER JOIN customers c
    ON o.customer_id = c.customer_id
INNER JOIN order_items oi
    ON o.order_id = oi.order_id
INNER JOIN products p
    ON oi.product_id = p.product_id;

-- 5. Find customers who have not placed any orders.
SELECT
    c.customer_id,
    c.customer_name
FROM customers c
LEFT JOIN orders o
    ON c.customer_id = o.customer_id
WHERE o.order_id IS NULL;


-- ==========================================
-- EXERCISE B: AGGREGATE FUNCTIONS
-- ==========================================

-- 1. Count the total number of customers.
SELECT COUNT(*) AS total_customers
FROM customers;

-- 2. Calculate the average product price.
SELECT AVG(price) AS average_price
FROM products;

-- 3. Find the minimum and maximum product prices.
SELECT
    MIN(price) AS minimum_price,
    MAX(price) AS maximum_price
FROM products;

-- 4. Calculate the total quantity sold for each product.
SELECT
    p.product_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM products p
INNER JOIN order_items oi
    ON p.product_id = oi.product_id
GROUP BY p.product_id, p.product_name;

-- 5. Calculate revenue for each order.
SELECT
    o.order_id,
    SUM(oi.quantity * oi.unit_price) AS order_total
FROM orders o
INNER JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY o.order_id;

-- 6. Find customers with more than one order.
SELECT
    c.customer_id,
    c.customer_name,
    COUNT(o.order_id) AS total_orders
FROM customers c
INNER JOIN orders o
    ON c.customer_id = o.customer_id
GROUP BY c.customer_id, c.customer_name
HAVING COUNT(o.order_id) > 1;

-- 7. Calculate the total revenue of completed orders.
SELECT
    SUM(oi.quantity * oi.unit_price) AS total_revenue
FROM orders o
INNER JOIN order_items oi
    ON o.order_id = oi.order_id
WHERE o.status = 'completed';


-- ==========================================
-- EXERCISE C: SUBQUERIES AND REPORTS
-- ==========================================

-- 1. Find products with a price above the average price.
SELECT
    product_name,
    price
FROM products
WHERE price > (
    SELECT AVG(price)
    FROM products
);

-- 2. Find customers who have placed at least one order.
SELECT
    customer_id,
    customer_name
FROM customers
WHERE customer_id IN (
    SELECT customer_id
    FROM orders
);

-- 3. Find the most expensive product.
SELECT
    product_name,
    price
FROM products
WHERE price = (
    SELECT MAX(price)
    FROM products
);

-- 4. Find products that have never been ordered.
SELECT
    product_id,
    product_name
FROM products
WHERE product_id NOT IN (
    SELECT product_id
    FROM order_items
);

-- 5. Calculate total spending for each customer.
SELECT
    c.customer_id,
    c.customer_name,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0)
        AS total_spending
FROM customers c
LEFT JOIN orders o
    ON c.customer_id = o.customer_id
LEFT JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY c.customer_id, c.customer_name
ORDER BY total_spending DESC;

-- 6. Create a sales report by category.
SELECT
    cat.category_name,
    SUM(oi.quantity) AS total_items_sold,
    SUM(oi.quantity * oi.unit_price) AS total_revenue
FROM categories cat
INNER JOIN products p
    ON cat.category_id = p.category_id
INNER JOIN order_items oi
    ON p.product_id = oi.product_id
INNER JOIN orders o
    ON oi.order_id = o.order_id
WHERE o.status = 'completed'
GROUP BY cat.category_id, cat.category_name
ORDER BY total_revenue DESC;

-- 7. Display the number of orders by status.
SELECT
    status,
    COUNT(*) AS total_orders
FROM orders
GROUP BY status;

-- 8. Find categories whose average product price is above
-- the average price of all products.
SELECT
    c.category_name,
    AVG(p.price) AS category_average_price
FROM categories c
INNER JOIN products p
    ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
HAVING AVG(p.price) > (
    SELECT AVG(price)
    FROM products
);
