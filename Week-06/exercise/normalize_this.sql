
-- Week 06 Exercise 3: Database Normalization

CREATE DATABASE week06_normalization;
USE week06_normalization;

-- Original unnormalized data:
-- Student information and multiple courses are stored together.

CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL
);

CREATE TABLE courses (
    course_id INT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL
);

CREATE TABLE enrollments (
    student_id INT,
    course_id INT,
    enrollment_date DATE,
    grade DECIMAL(4,2),
    PRIMARY KEY (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

INSERT INTO students VALUES
(1, 'Nguyen An'),
(2, 'Tran Binh');

INSERT INTO courses VALUES
(101, 'Database Systems'),
(102, 'PHP Programming');

INSERT INTO enrollments VALUES
(1, 101, '2026-09-01', 8.5),
(1, 102, '2026-09-02', 9.0),
(2, 101, '2026-09-01', 7.5);

-- Display normalized data
SELECT
    students.student_id,
    students.student_name,
    courses.course_name,
    enrollments.enrollment_date,
    enrollments.grade
FROM enrollments
JOIN students
    ON enrollments.student_id = students.student_id
JOIN courses
    ON enrollments.course_id = courses.course_id;
