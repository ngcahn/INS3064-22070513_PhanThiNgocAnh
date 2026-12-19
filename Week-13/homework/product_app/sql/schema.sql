CREATE DATABASE IF NOT EXISTS product_app_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE product_app_db;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT DEFAULT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE SET NULL
);

INSERT INTO categories (name, description)
SELECT 'Electronics', 'Electronic devices and accessories'
WHERE NOT EXISTS (
    SELECT 1 FROM categories WHERE name = 'Electronics'
);

INSERT INTO categories (name, description)
SELECT 'Books', 'Books and learning materials'
WHERE NOT EXISTS (
    SELECT 1 FROM categories WHERE name = 'Books'
);

INSERT INTO categories (name, description)
SELECT 'Clothing', 'Clothing and fashion'
WHERE NOT EXISTS (
    SELECT 1 FROM categories WHERE name = 'Clothing'
);

INSERT INTO categories (name, description)
SELECT 'Accessories', 'Personal and computer accessories'
WHERE NOT EXISTS (
    SELECT 1 FROM categories WHERE name = 'Accessories'
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(255) DEFAULT NULL,
    remember_expires_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
