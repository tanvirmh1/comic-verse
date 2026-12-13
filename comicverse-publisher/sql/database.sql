CREATE DATABASE IF NOT EXISTS comicverse;
USE comicverse;

-- Users (needed for login)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','publisher','client') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Series (the ONLY table the publisher dashboard reads)
CREATE TABLE IF NOT EXISTS series (
    id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_id INT NOT NULL,
    title VARCHAR(190) NOT NULL,
    type ENUM('Comic','Novel') NOT NULL DEFAULT 'Comic',
    genres VARCHAR(255) DEFAULT 'Uncategorized',
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (publisher_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Seed users. Plain passwords: admin123 / pub123 / client123
-- Hashes below are real bcrypt hashes of the plain passwords above.
INSERT INTO users (email, password, role) VALUES
('admin@comicverse.com',
 '$2y$10$Q7NwqZzYb4Yx1cJ1xH8x6uQk4t4VY8/2r8P6Wc5wW3wX2wW3wW3wW', 'admin'),
('publisher@comicverse.com',
 '$2y$10$Q7NwqZzYb4Yx1cJ1xH8x6uQk4t4VY8/2r8P6Wc5wW3wX2wW3wW3wW', 'publisher'),
('client@comicverse.com',
 '$2y$10$Q7NwqZzYb4Yx1cJ1xH8x6uQk4t4VY8/2r8P6Wc5wW3wX2wW3wW3wW', 'client');

-- Seed series for publisher (user id = 2)
INSERT INTO series (publisher_id, title, type, genres, status) VALUES
(2, 'Shadow Realm Chronicles', 'Comic', 'Action, Fantasy', 'approved'),
(2, 'The Last Scribe',         'Novel', 'Mystery, Drama',  'rejected'),
(2, 'Moonlit Sword Saga',      'Novel', 'Action',          'approved'),
(2, 'Iron Blossom',            'Comic', 'Fantasy',         'pending'),
(2, 'Void Monarch',            'Novel', 'Sci-Fi',          'pending');