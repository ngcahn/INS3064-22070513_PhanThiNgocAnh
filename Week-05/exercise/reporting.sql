
-- Week 05 Exercise 3: Reporting

CREATE DATABASE week05_reporting;
USE week05_reporting;

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    order_date DATE NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL,
    status VARCHAR(30)
);

INSERT INTO orders
(customer_name, order_date, total_amount, status)
VALUES
('Nguyen An', '2026-01-05', 1500000, 'Completed'),
('Tran Binh', '2026-01-10', 2500000, 'Completed'),
('Le Cuong', '2026-02-15', 1200000, 'Pending'),
('Pham Dung', '2026-02-20', 3000000, 'Completed'),
('Hoang Giang', '2026-03-01', 1800000, 'Cancelled');

-- Total revenue
SELECT SUM(total_amount) AS total_revenue
FROM orders
WHERE status = 'Completed';

-- Number of orders by status
SELECT status, COUNT(*) AS order_count
FROM orders
GROUP BY status;

-- Monthly revenue
SELECT
    YEAR(order_date) AS order_year,
    MONTH(order_date) AS order_month,
    SUM(total_amount) AS monthly_revenue
FROM orders
WHERE status = 'Completed'
GROUP BY YEAR(order_date), MONTH(order_date)
ORDER BY order_year, order_month;

-- Highest value order
SELECT *
FROM orders
ORDER BY total_amount DESC
LIMIT 1;
