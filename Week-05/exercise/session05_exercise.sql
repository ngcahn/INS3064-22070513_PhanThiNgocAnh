
-- INS3064 Week 05 Exercise
-- Student: Phan Thi Ngoc Anh
-- Student ID: 22070513
-- Assignment: Introduction to SQL
-- Date: 2026-12-03

USE shop_db;

-- ==========================================
-- EXERCISE A: BASIC CRUD
-- ==========================================

-- Remove previous exercise sample data before inserting again.
DELETE FROM products
WHERE product_name IN (
    'iPhone 15',
    'Samsung Galaxy S24',
    'MacBook Air',
    'iPad Pro',
    'Pro Gaming Mouse',
    'Office Chair',
    'SQL Advanced Book',
    'MySQL Guide',
    'Inactive Headphones',
    'Inactive Keyboard'
);

-- INSERT: Add 10 products across different categories.
INSERT INTO products
(product_name, description, price, stock_qty, category_id, is_active)
VALUES
('iPhone 15', 'Apple smartphone', 999.00, 20, 1, 1),
('Samsung Galaxy S24', 'Samsung smartphone', 899.00, 15, 1, 1),
('MacBook Air', 'Apple laptop', 1299.00, 10, 1, 1),
('iPad Pro', 'Apple tablet', 1099.00, 12, 1, 1),
('Pro Gaming Mouse', 'Gaming computer mouse', 79.00, 30, 1, 1),
('Office Chair', 'Ergonomic office chair', 150.00, 8, 4, 1),
('SQL Advanced Book', 'Advanced SQL textbook', 45.00, 25, 3, 1),
('MySQL Guide', 'MySQL learning book', 35.00, 18, 3, 1),
('Inactive Headphones', 'Old headphones', 50.00, 0, 1, 0),
('Inactive Keyboard', 'Old keyboard', 40.00, 0, 1, 0);

-- READ: Find products with price greater than 100.
SELECT *
FROM products
WHERE price > 100;

-- Find products with prices between 30 and 100.
SELECT *
FROM products
WHERE price BETWEEN 30 AND 100;

-- Find products containing the word "Pro".
SELECT *
FROM products
WHERE product_name LIKE '%Pro%';

-- Find products belonging to categories 1 and 4.
SELECT *
FROM products
WHERE category_id IN (1, 4);

-- UPDATE: Modify the price and stock of iPhone 15.
UPDATE products
SET price = 949.00,
    stock_qty = 25
WHERE product_name = 'iPhone 15';

-- DELETE: Remove inactive products.
DELETE FROM products
WHERE is_active = 0;

-- Display the remaining products.
SELECT *
FROM products
ORDER BY product_id;


-- ==========================================
-- EXERCISE B: ADVANCED QUERIES
-- ==========================================

-- 1. Sort products by price from highest to lowest.
SELECT *
FROM products
ORDER BY price DESC;

-- 2. Display the five most expensive products.
SELECT *
FROM products
ORDER BY price DESC
LIMIT 5;

-- 3. Display page 2 with three products per page.
SELECT *
FROM products
ORDER BY product_id
LIMIT 3 OFFSET 3;

-- 4. Search for products containing "Book".
SELECT *
FROM products
WHERE product_name LIKE '%Book%';

-- 5. Count the number of products in each category.
SELECT
    category_id,
    COUNT(*) AS total_products
FROM products
GROUP BY category_id;

-- 6. Calculate average, minimum, and maximum prices.
SELECT
    AVG(price) AS average_price,
    MIN(price) AS minimum_price,
    MAX(price) AS maximum_price
FROM products;

-- 7. Calculate total inventory value.
SELECT
    SUM(price * stock_qty) AS total_inventory_value
FROM products;

-- 8. Find categories with more than one product.
SELECT
    category_id,
    COUNT(*) AS total_products
FROM products
GROUP BY category_id
HAVING COUNT(*) > 1;


-- ==========================================
-- EXERCISE C: REPORTING (BONUS)
-- ==========================================

-- Report 1: Calculate total inventory value.
SELECT
    SUM(price * stock_qty) AS total_inventory_value
FROM products;

-- Report 2: Display stock status using CASE.
SELECT
    product_name,
    stock_qty,
    CASE
        WHEN stock_qty = 0 THEN 'Out of Stock'
        WHEN stock_qty < 10 THEN 'Low Stock'
        ELSE 'In Stock'
    END AS stock_status
FROM products;

-- Report 3: Rank products by price within each category.
SET @category_rank := 0;
SET @current_category := NULL;

SELECT
    ranked.category_id,
    ranked.product_name,
    ranked.price,
    @category_rank := IF(
        @current_category = ranked.category_id,
        @category_rank + 1,
        1
    ) AS category_rank,
    @current_category := ranked.category_id AS current_category
FROM (
    SELECT category_id, product_name, price
    FROM products
    ORDER BY category_id, price DESC
) AS ranked;

-- Report 4: Group products into price ranges.
SELECT
    product_name,
    price,
    CASE
        WHEN price < 50 THEN 'Budget'
        WHEN price BETWEEN 50 AND 500 THEN 'Mid-range'
        ELSE 'Premium'
    END AS price_range
FROM products;

-- Report 5: Display dashboard statistics.
SELECT
    COUNT(*) AS total_products,
    SUM(stock_qty) AS total_stock,
    ROUND(AVG(price), 2) AS average_price,
    MIN(price) AS lowest_price,
    MAX(price) AS highest_price,
    SUM(price * stock_qty) AS inventory_value
FROM products;

-- Report 6: Find the top three products by inventory value.
SELECT
    product_name,
    price,
    stock_qty,
    price * stock_qty AS inventory_value
FROM products
ORDER BY inventory_value DESC
LIMIT 3;
