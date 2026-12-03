
-- Week 05 Exercise 2: Advanced Queries

CREATE DATABASE week05_advanced;
USE week05_advanced;

CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL
);

CREATE TABLE employees (
    employee_id INT AUTO_INCREMENT PRIMARY KEY,
    employee_name VARCHAR(100) NOT NULL,
    salary DECIMAL(10,2),
    department_id INT,
    FOREIGN KEY (department_id)
        REFERENCES departments(department_id)
);

INSERT INTO departments (department_name) VALUES
('IT'), ('HR'), ('Finance');

INSERT INTO employees (employee_name, salary, department_id) VALUES
('An', 15000000, 1),
('Binh', 12000000, 1),
('Cuong', 10000000, 2),
('Dung', 18000000, 3),
('Giang', 9000000, 2);

-- WHERE and ORDER BY
SELECT * FROM employees
WHERE salary > 10000000
ORDER BY salary DESC;

-- GROUP BY and HAVING
SELECT department_id, AVG(salary) AS average_salary
FROM employees
GROUP BY department_id
HAVING AVG(salary) > 10000000;

-- Subquery
SELECT employee_name, salary
FROM employees
WHERE salary > (
    SELECT AVG(salary) FROM employees
);
