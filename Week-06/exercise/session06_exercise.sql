
-- INS3064 Week 06 Exercise
-- Student: Phan Thi Ngoc Anh
-- Student ID: 22070513
-- Assignment: Database Design

-- ==========================================
-- EXERCISE A: BLOG DATABASE DESIGN
-- ==========================================

DROP DATABASE IF EXISTS blog_db;
CREATE DATABASE blog_db;
USE blog_db;

CREATE TABLE blog_users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    status ENUM('draft', 'published', 'archived')
        NOT NULL DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_posts_users
        FOREIGN KEY (user_id)
        REFERENCES blog_users(user_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_posts_categories
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    comment_content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_posts
        FOREIGN KEY (post_id)
        REFERENCES posts(post_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_comments_users
        FOREIGN KEY (user_id)
        REFERENCES blog_users(user_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tags (
    tag_id INT AUTO_INCREMENT PRIMARY KEY,
    tag_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE post_tags (
    post_id INT NOT NULL,
    tag_id INT NOT NULL,
    PRIMARY KEY (post_id, tag_id),
    CONSTRAINT fk_post_tags_posts
        FOREIGN KEY (post_id)
        REFERENCES posts(post_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_post_tags_tags
        FOREIGN KEY (tag_id)
        REFERENCES tags(tag_id)
        ON DELETE CASCADE
) ENGINE=InnoDB;

-- Check all Blog tables.
SHOW TABLES;

DESCRIBE blog_users;
DESCRIBE categories;
DESCRIBE posts;
DESCRIBE comments;
DESCRIBE tags;
DESCRIBE post_tags;


-- ==========================================
-- EXERCISE B: E-COMMERCE DATABASE DESIGN
-- ==========================================

DROP DATABASE IF EXISTS ecommerce_db;
CREATE DATABASE ecommerce_db;
USE ecommerce_db;

CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    parent_id INT NULL,
    CONSTRAINT fk_categories_parent
        FOREIGN KEY (parent_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_products_category (category_id),
    CONSTRAINT fk_products_categories
        FOREIGN KEY (category_id)
        REFERENCES categories(category_id)
        ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM(
        'pending',
        'processing',
        'shipped',
        'delivered',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    INDEX idx_orders_customer (customer_id),
    CONSTRAINT fk_orders_customers
        FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    INDEX idx_order_items_order (order_id),
    INDEX idx_order_items_product (product_id),
    CONSTRAINT fk_order_items_orders
        FOREIGN KEY (order_id)
        REFERENCES orders(order_id)
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_products
        FOREIGN KEY (product_id)
        REFERENCES products(product_id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Check all E-commerce tables.
SHOW TABLES;

DESCRIBE customers;
DESCRIBE categories;
DESCRIBE products;
DESCRIBE orders;
DESCRIBE order_items;


-- ==========================================
-- EXERCISE C: NORMALIZE THIS (BONUS)
-- ==========================================

DROP DATABASE IF EXISTS normalization_db;
CREATE DATABASE normalization_db;
USE normalization_db;

-- Original denormalized table.
CREATE TABLE raw_student_courses (
    student_id INT,
    student_name VARCHAR(100),
    student_email VARCHAR(100),
    course_id INT,
    course_name VARCHAR(100),
    instructor_id INT,
    instructor_name VARCHAR(100),
    instructor_email VARCHAR(100),
    grade DECIMAL(4,2)
);

INSERT INTO raw_student_courses VALUES
(1, 'An Nguyen', 'an@example.com', 101,
 'Database Systems', 10, 'Mr. Smith', 'smith@example.com', 8.50),
(1, 'An Nguyen', 'an@example.com', 102,
 'Web Development', 11, 'Ms. Brown', 'brown@example.com', 9.00),
(2, 'Binh Tran', 'binh@example.com', 101,
 'Database Systems', 10, 'Mr. Smith', 'smith@example.com', 7.50),
(2, 'Binh Tran', 'binh@example.com', 103,
 'Programming', 12, 'Mr. Jones', 'jones@example.com', 8.00),
(3, 'Chi Le', 'chi@example.com', 102,
 'Web Development', 11, 'Ms. Brown', 'brown@example.com', 9.50);

-- Normalized table 1: Students.
CREATE TABLE students (
    student_id INT PRIMARY KEY,
    student_name VARCHAR(100) NOT NULL,
    student_email VARCHAR(100) NOT NULL UNIQUE
);

-- Normalized table 2: Instructors.
CREATE TABLE instructors (
    instructor_id INT PRIMARY KEY,
    instructor_name VARCHAR(100) NOT NULL,
    instructor_email VARCHAR(100) NOT NULL UNIQUE
);

-- Normalized table 3: Courses.
CREATE TABLE courses (
    course_id INT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    instructor_id INT NOT NULL,
    CONSTRAINT fk_courses_instructors
        FOREIGN KEY (instructor_id)
        REFERENCES instructors(instructor_id)
);

-- Normalized table 4: Enrollments.
CREATE TABLE enrollments (
    student_id INT,
    course_id INT,
    grade DECIMAL(4,2),
    PRIMARY KEY (student_id, course_id),
    CONSTRAINT fk_enrollments_students
        FOREIGN KEY (student_id)
        REFERENCES students(student_id),
    CONSTRAINT fk_enrollments_courses
        FOREIGN KEY (course_id)
        REFERENCES courses(course_id)
);

-- Insert unique students.
INSERT INTO students
SELECT DISTINCT student_id, student_name, student_email
FROM raw_student_courses;

-- Insert unique instructors.
INSERT INTO instructors
SELECT DISTINCT instructor_id, instructor_name, instructor_email
FROM raw_student_courses;

-- Insert unique courses.
INSERT INTO courses
SELECT DISTINCT course_id, course_name, instructor_id
FROM raw_student_courses;

-- Insert student course enrollments.
INSERT INTO enrollments
SELECT student_id, course_id, grade
FROM raw_student_courses;

-- Display normalized tables.
SELECT * FROM students;
SELECT * FROM instructors;
SELECT * FROM courses;
SELECT * FROM enrollments;

-- Reconstruct the original information using JOIN.
SELECT
    s.student_id,
    s.student_name,
    s.student_email,
    c.course_id,
    c.course_name,
    i.instructor_id,
    i.instructor_name,
    i.instructor_email,
    e.grade
FROM enrollments e
JOIN students s
    ON e.student_id = s.student_id
JOIN courses c
    ON e.course_id = c.course_id
JOIN instructors i
    ON c.instructor_id = i.instructor_id
ORDER BY s.student_id, c.course_id;
