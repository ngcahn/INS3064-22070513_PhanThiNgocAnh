
-- Week 07 Exercise 2: Aggregate Functions

CREATE DATABASE week07_aggregate;
USE week07_aggregate;

CREATE TABLE sales (
    sale_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(100),
    category VARCHAR(50),
    quantity INT,
    unit_price DECIMAL(10,2)
);

INSERT INTO sales (product_name, category, quantity, unit_price) VALUES
('Laptop', 'Electronics', 2, 15000000),
('Mouse', 'Electronics', 5, 250000),
('Notebook', 'Stationery', 10, 30000),
('Pen', 'Stationery', 20, 10000),
('Keyboard', 'Electronics', 3, 500000);

-- COUNT
SELECT COUNT(*) AS total_sales FROM sales;

-- SUM
SELECT SUM(quantity * unit_price) AS total_revenue
FROM sales;

-- AVG
SELECT AVG(unit_price) AS average_price
FROM sales;

-- MIN and MAX
SELECT MIN(unit_price) AS lowest_price,
       MAX(unit_price) AS highest_price
FROM sales;

-- GROUP BY
SELECT category,
       SUM(quantity * unit_price) AS category_revenue
FROM sales
GROUP BY category;

-- HAVING
SELECT category,
       SUM(quantity * unit_price) AS category_revenue
FROM sales
GROUP BY category
HAVING SUM(quantity * unit_price) > 1000000;
