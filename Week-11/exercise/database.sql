
CREATE DATABASE IF NOT EXISTS product_model_db;

USE product_model_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0
);

INSERT INTO products (name, price, stock) VALUES
('Laptop', 15000000, 5),
('Mouse', 250000, 20),
('Keyboard', 500000, 15);
