DROP TABLE IF EXISTS book_requests;
DROP TABLE IF EXISTS books;
DROP TABLE IF EXISTS unlocks;
DROP TABLE IF EXISTS users;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    forename VARCHAR(50) NOT NULL,
    surname VARCHAR(50) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    price DECIMAL(10,2) DEFAULT 0.00,
    booktype VARCHAR(20) NOT NULL,
    bookformat VARCHAR(10) DEFAULT 'Physical',
    bcondition VARCHAR(20) NOT NULL,
    description TEXT,
    cover VARCHAR(255),
    bookfile VARCHAR(255),
    preview_pages INT DEFAULT 4,
    locked VARCHAR(10) DEFAULT 'Yes',
    owner_id INT NOT NULL,
    status VARCHAR(20) DEFAULT 'Available',
    added_on DATE NOT NULL,
    FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS book_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    reqtype VARCHAR(20) NOT NULL,
    message TEXT,
    status VARCHAR(20) DEFAULT 'Pending',
    reqdate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS unlocks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT NOT NULL,
    user_id INT NOT NULL,
    unlocked_on TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uq_unlock (book_id, user_id)
) ENGINE=InnoDB;

INSERT INTO users (forename, surname, username, password, age, email) VALUES
('Ali', 'Khan', 'alikhan', '$2y$12$rHBrEX4/jBRi.3WtlXaZaOh2v8xO/YUDtce3NgQcrAbF8/cY9DWla', 20, 'ali@example.com'),
('Sara', 'Ahmed', 'saraahmed', '$2y$12$nUZTJbNWxTnuOwZmQfghTuEKfRV.aoduD7yswbHxTQG9ysr1gmLLW', 21, 'sara@example.com'),
('Hamza', 'Ali', 'hamzaali', '$2y$12$WT1NTvSorH8dFxUIWeQ76.5drGmh8dMxBhtaYKH6xBgSZ0nCofdfW', 22, 'hamza@example.com');

INSERT INTO books (title, author, category, price, booktype, bookformat, bcondition, description, cover, bookfile, preview_pages, locked, owner_id, status, added_on) VALUES
('Introduction to Algorithms', 'Thomas Cormen', 'Computer Science', 1200.00, 'Sell', 'Physical', 'Good', 'Third edition, all chapters included, slight highlight marks.', NULL, NULL, 4, 'Yes', 1, 'Available', '2026-12-01'),
('Database System Concepts', 'Abraham Silberschatz', 'Computer Science', 0.00, 'Lend', 'Physical', 'Very Good', 'Complete book for DBMS course, can be borrowed for one semester.', NULL, NULL, 4, 'Yes', 1, 'Available', '2026-12-02'),
('Physics for Scientists', 'Serway Jewett', 'Physics', 900.00, 'Sell', 'Physical', 'Good', 'Useful for entry test and university physics courses.', NULL, NULL, 4, 'Yes', 2, 'Available', '2026-12-03'),
('Organic Chemistry', 'Paula Bruice', 'Chemistry', 0.00, 'Exchange', 'Physical', 'Fair', 'Want to exchange with any math or programming book.', NULL, NULL, 4, 'Yes', 2, 'Available', '2026-12-04'),
('Calculus Made Easy', 'Silvanus Thompson', 'Mathematics', 500.00, 'Sell', 'Physical', 'Very Good', 'Best book for learning calculus basics.', NULL, NULL, 4, 'Yes', 3, 'Available', '2026-12-05'),
('Python Programming', 'John Zelle', 'Computer Science', 0.00, 'Lend', 'Physical', 'Good', 'Great for beginners, available for lending.', NULL, NULL, 4, 'Yes', 3, 'Available', '2026-12-06'),
('Data Structures Notes', 'M Mudassar', 'Computer Science', 200.00, 'Sell', 'Digital', 'New', 'Complete PDF notes of data structures with all topics and solved examples. First 4 pages are free preview, rest is locked.', 'uploads/covers/datastructures_cover.jpg', 'uploads/pdfs/datastructures_notes.pdf', 4, 'Yes', 1, 'Available', '2026-12-07');

INSERT INTO book_requests (book_id, sender_id, receiver_id, reqtype, message, status) VALUES
(1, 2, 1, 'Buy', 'I need this book for my semester project.', 'Pending'),
(6, 1, 3, 'Lend', 'Can I borrow this for two weeks?', 'Pending');
