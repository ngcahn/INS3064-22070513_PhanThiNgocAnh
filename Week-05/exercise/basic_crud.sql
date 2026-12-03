
-- Week 05 Exercise 1: Basic CRUD

CREATE DATABASE week05_crud;
USE week05_crud;

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    age INT,
    major VARCHAR(100)
);

-- CREATE
INSERT INTO students (full_name, email, age, major) VALUES
('Nguyen Van An', 'an@gmail.com', 21, 'Information Technology'),
('Tran Thi Binh', 'binh@gmail.com', 20, 'Business Administration'),
('Le Van Cuong', 'cuong@gmail.com', 22, 'Management Information Systems');

-- READ
SELECT * FROM students;

-- UPDATE
UPDATE students
SET age = 23
WHERE student_id = 1;

SELECT * FROM students;

-- DELETE
DELETE FROM students
WHERE student_id = 3;

SELECT * FROM students;
