
-- Week 07 Exercise 3: Complex SQL Queries

CREATE DATABASE week07_complex;
USE week07_complex;

CREATE TABLE customers (
    customer_id INT PRIMARY KEY,
    customer_name VARCHAR(100)
);

CREATE TABLE orders (
    order_id INT PRIMARY KEY,
    customer_id INT,
    order_date DATE,
    total_amount DECIMAL(10,2),
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
);

CREATE TABLE products (
    product_id INT PRIMARY KEY,
    product_name VARCHAR(100),
    price DECIMAL(10,2)
);

INSERT INTO customers VALUES
(1, 'Nguyen An'),
(2, 'Tran Binh'),
(3, 'Le Cuong');

INSERT INTO orders VALUES
(101, 1, '2026-11-01', 2000000),
(102, 1, '2026-11-05', 1500000),
(103, 2, '2026-11-10', 3000000);

INSERT INTO products VALUES
(1, 'Laptop', 15000000),
(2, 'Mouse', 250000),
(3, 'Keyboard', 500000);

-- Multiple-table JOIN
SELECT customers.customer_name,
       orders.order_id,
       orders.total_amount
FROM customers
INNER JOIN orders
ON customers.customer_id = orders.customer_id;

-- Subquery
SELECT customer_name
FROM customers
WHERE customer_id IN (
    SELECT customer_id
    FROM orders
    WHERE total_amount > 2000000
);

-- LEFT JOIN and COUNT
SELECT customers.customer_name,
       COUNT(orders.order_id) AS total_orders
FROM customers
LEFT JOIN orders
ON customers.customer_id = orders.customer_id
GROUP BY customers.customer_id, customers.customer_name;

-- ORDER BY and LIMIT
SELECT * FROM orders
ORDER BY total_amount DESC
LIMIT 2;
