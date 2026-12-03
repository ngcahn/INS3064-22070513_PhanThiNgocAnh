
-- Week 04 Exercise 3: Library Database

CREATE DATABASE library_database;
USE library_database;

CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20)
);

CREATE TABLE books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100),
    publication_year INT
);

CREATE TABLE loans (
    loan_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    book_id INT NOT NULL,
    loan_date DATE NOT NULL,
    return_date DATE,
    FOREIGN KEY (member_id)
        REFERENCES members(member_id),
    FOREIGN KEY (book_id)
        REFERENCES books(book_id)
);

INSERT INTO members (full_name, email, phone) VALUES
('Nguyen Van An', 'an@gmail.com', '0912345678'),
('Tran Thi Binh', 'binh@gmail.com', '0987654321');

INSERT INTO books (title, author, publication_year) VALUES
('Database Systems', 'Thomas Connolly', 2014),
('Learning PHP', 'Robin Nixon', 2021),
('Clean Code', 'Robert C. Martin', 2008);

INSERT INTO loans (member_id, book_id, loan_date, return_date) VALUES
(1, 1, '2026-12-01', '2026-12-15'),
(2, 2, '2026-12-02', NULL);

SELECT * FROM members;
SELECT * FROM books;
SELECT * FROM loans;
