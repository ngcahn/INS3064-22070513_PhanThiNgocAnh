
-- Week 07 Exercise 1: SQL JOINs

CREATE DATABASE week07_joins;
USE week07_joins;

CREATE TABLE departments (
    department_id INT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL
);

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    department_id INT
);

INSERT INTO departments VALUES
(1, 'Information Technology'),
(2, 'Business Administration'),
(3, 'Management Information Systems');

INSERT INTO students VALUES
(101, 'Nguyen An', 1),
(102, 'Tran Binh', 2),
(103, 'Le Cuong', 1),
(104, 'Pham Dung', NULL);

-- INNER JOIN
SELECT students.student_name, departments.department_name
FROM students
INNER JOIN departments
ON students.department_id = departments.department_id;

-- LEFT JOIN
SELECT students.student_name, departments.department_name
FROM students
LEFT JOIN departments
ON students.department_id = departments.department_id;

-- RIGHT JOIN
SELECT students.student_name, departments.department_name
FROM students
RIGHT JOIN departments
ON students.department_id = departments.department_id;
