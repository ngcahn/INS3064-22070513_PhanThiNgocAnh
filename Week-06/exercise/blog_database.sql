
-- Week 06 Exercise 1: Blog Database

CREATE DATABASE week06_blog;
USE week06_blog;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

CREATE TABLE posts (
    post_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL,
    category_id INT,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    comment_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    FOREIGN KEY (post_id) REFERENCES posts(post_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

INSERT INTO users (username, email) VALUES
('ngocanh', 'ngocanh@gmail.com'),
('student01', 'student01@gmail.com');

INSERT INTO categories (category_name) VALUES
('Technology'), ('Education');

INSERT INTO posts (title, content, user_id, category_id) VALUES
('Learning PHP', 'Introduction to PHP programming.', 1, 1),
('Database Basics', 'Understanding relational databases.', 2, 2);

INSERT INTO comments (comment_text, post_id, user_id) VALUES
('Very useful article.', 1, 2),
('Thank you for sharing.', 2, 1);

SELECT * FROM posts;
SELECT * FROM comments;
