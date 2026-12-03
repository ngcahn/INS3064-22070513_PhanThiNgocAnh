
-- Week 04 Exercise 1: Student Database

CREATE DATABASE student_database;
USE student_database;

CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100) NOT NULL
);

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_code VARCHAR(20) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    date_of_birth DATE,
    department_id INT,
    FOREIGN KEY (department_id)
        REFERENCES departments(department_id)
);

INSERT INTO departments (department_name) VALUES
('Information Technology'),
('Business Administration'),
('Management Information Systems');

INSERT INTO students
(student_code, full_name, email, date_of_birth, department_id)
VALUES
('22070513', 'Phan Thi Ngoc Anh', 'ngocanh@gmail.com', '2004-10-13', 3),
('22070514', 'Nguyen Van An', 'an@gmail.com', '2004-05-20', 1),
('22070515', 'Tran Thi Binh', 'binh@gmail.com', '2004-08-15', 2);

SELECT * FROM departments;
SELECT * FROM students;
