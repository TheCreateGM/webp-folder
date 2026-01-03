-- Database setup for Library Management System
-- Run this in phpMyAdmin or MySQL command line

CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

-- Create staff table
CREATE TABLE IF NOT EXISTS staff (
    staff_id INT AUTO_INCREMENT PRIMARY KEY,
    staff_name VARCHAR(100) NOT NULL,
    staff_email VARCHAR(100) NOT NULL UNIQUE,
    staff_role VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create publisher table
CREATE TABLE IF NOT EXISTS publisher (
    publisher_id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_name VARCHAR(100) NOT NULL,
    publisher_address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create author table
CREATE TABLE IF NOT EXISTS author (
    author_id INT AUTO_INCREMENT PRIMARY KEY,
    author_name VARCHAR(100) NOT NULL,
    author_bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create book table
CREATE TABLE IF NOT EXISTS book (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    book_title VARCHAR(200) NOT NULL,
    publisher_id INT,
    book_published_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (publisher_id) REFERENCES publisher(publisher_id) ON DELETE SET NULL
);

-- Create book_author junction table (for many-to-many relationship)
CREATE TABLE IF NOT EXISTS book_author (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    author_id INT,
    FOREIGN KEY (book_id) REFERENCES book(book_id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES author(author_id) ON DELETE CASCADE,
    UNIQUE KEY unique_book_author (book_id, author_id)
);

-- Insert sample data
INSERT INTO staff (staff_name, staff_email, staff_role) VALUES
('John Doe', 'john@library.com', 'Librarian'),
('Jane Smith', 'jane@library.com', 'Assistant');

INSERT INTO publisher (publisher_name, publisher_address) VALUES
('Penguin Books', 'New York, USA'),
('Oxford University Press', 'Oxford, UK'),
('McGraw-Hill', 'New York, USA');

INSERT INTO author (author_name, author_bio) VALUES
('George Orwell', 'British author and journalist'),
('J.K. Rowling', 'British author of Harry Potter series'),
('Stephen King', 'American horror and fiction writer');

-- Display tables
SHOW TABLES;