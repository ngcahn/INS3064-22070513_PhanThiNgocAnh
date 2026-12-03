
-- INS3064 Week 04 Exercise
-- Student: Phan Thi Ngoc Anh
-- Student ID: 22070513

-- ==========================================
-- EXERCISE A: STUDENT DATABASE
-- ==========================================

DROP DATABASE IF EXISTS student_management;
CREATE DATABASE student_management;
USE student_management;

CREATE TABLE classes (
    class_id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(100) NOT NULL,
    academic_year VARCHAR(20)
);

CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    gender ENUM('Male', 'Female', 'Other'),
    date_of_birth DATE,
    class_id INT,
    CONSTRAINT fk_students_classes
        FOREIGN KEY (class_id)
        REFERENCES classes(class_id)
        ON DELETE SET NULL
);

DESCRIBE classes;
DESCRIBE students;

INSERT INTO classes (class_name, academic_year) VALUES
('MIS01', '2026-2027'),
('MIS02', '2026-2027');

INSERT INTO students
(student_name, email, gender, date_of_birth, class_id)
VALUES
('Nguyen An', 'an@example.com', 'Male', '2004-01-10', 1),
('Tran Binh', 'binh@example.com', 'Male', '2004-02-15', 1),
('Le Chi', 'chi@example.com', 'Female', '2004-03-20', 1),
('Pham Dung', 'dung@example.com', 'Other', '2004-04-25', 2),
('Hoang Giang', 'giang@example.com', 'Female', '2004-05-30', 2);

SELECT * FROM classes;
SELECT * FROM students;


-- ==========================================
-- EXERCISE B: PRODUCT DATABASE
-- ==========================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db;
USE shop_db;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
);

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
);

DESCRIBE categories;
DESCRIBE products;

INSERT INTO categories (category_name, description) VALUES
('Electronics', 'Electronic devices and accessories'),
('Clothing', 'Clothes and fashion products'),
('Books', 'Books and learning materials'),
('Home', 'Home and kitchen products');

INSERT INTO products
(product_name, description, price, stock_qty, category_id)
VALUES
('Laptop Pro', 'Professional laptop', 1500.00, 10, 1),
('Smartphone', 'Modern smartphone', 800.00, 15, 1),
('Wireless Mouse', 'Computer mouse', 25.00, 30, 1),
('T-shirt', 'Cotton T-shirt', 15.00, 50, 2),
('Jeans', 'Casual jeans', 40.00, 20, 2),
('SQL Basics', 'Database learning book', 30.00, 12, 3),
('Desk Lamp', 'LED desk lamp', 22.00, 18, 4),
('Water Bottle', 'Reusable water bottle', 12.00, 25, 4);

SELECT * FROM categories;
SELECT * FROM products;


-- ==========================================
-- EXERCISE C: LIBRARY DATABASE
-- ==========================================

DROP DATABASE IF EXISTS library_db;
CREATE DATABASE library_db;
USE library_db;

CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    author VARCHAR(100) NOT NULL,
    isbn VARCHAR(20) NOT NULL UNIQUE,
    total_copies INT NOT NULL DEFAULT 1,
    available_copies INT NOT NULL DEFAULT 1,
    CHECK (total_copies >= 0),
    CHECK (available_copies >= 0)
);

CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    member_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    is_active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE borrowings (
    borrowing_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    member_id INT NOT NULL,
    borrow_date DATE NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE NULL,
    status ENUM('borrowed', 'returned', 'overdue')
        NOT NULL DEFAULT 'borrowed',
    CONSTRAINT fk_borrowings_books
        FOREIGN KEY (book_id)
        REFERENCES books(book_id)
        ON DELETE RESTRICT,
    CONSTRAINT fk_borrowings_members
        FOREIGN KEY (member_id)
        REFERENCES members(member_id)
        ON DELETE RESTRICT
);

DESCRIBE books;
DESCRIBE members;
DESCRIBE borrowings;

INSERT INTO books
(title, author, isbn, total_copies, available_copies)
VALUES
('Database Systems', 'Thomas Connolly', 'ISBN001', 5, 4),
('Learning PHP', 'Kevin Tatroe', 'ISBN002', 4, 3),
('Clean Code', 'Robert Martin', 'ISBN003', 3, 2),
('The Pragmatic Programmer', 'David Thomas', 'ISBN004', 4, 4),
('Introduction to SQL', 'John Smith', 'ISBN005', 6, 5);

INSERT INTO members (member_name, email, phone) VALUES
('Nguyen An', 'member1@example.com', '0901000001'),
('Tran Binh', 'member2@example.com', '0901000002'),
('Le Chi', 'member3@example.com', '0901000003');

INSERT INTO borrowings
(book_id, member_id, borrow_date, due_date, return_date, status)
VALUES
(1, 1, '2026-11-01', '2026-11-15', NULL, 'borrowed'),
(2, 2, '2026-11-02', '2026-11-16', NULL, 'borrowed'),
(3, 3, '2026-10-01', '2026-10-15', '2026-10-12', 'returned'),
(4, 1, '2026-11-03', '2026-11-17', NULL, 'borrowed'),
(5, 2, '2026-10-01', '2026-10-14', NULL, 'overdue');

SELECT * FROM books;
SELECT * FROM members;
SELECT * FROM borrowings;
