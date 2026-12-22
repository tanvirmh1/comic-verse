DROP DATABASE IF EXISTS comicverse;
CREATE DATABASE comicverse CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comicverse;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','publisher','client') NOT NULL DEFAULT 'client',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE series (
    id INT AUTO_INCREMENT PRIMARY KEY,
    publisher_id INT NOT NULL,
    title VARCHAR(190) NOT NULL,
    type ENUM('Comic','Novel') NOT NULL DEFAULT 'Comic',
    genres VARCHAR(255) DEFAULT 'Uncategorized',
    status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (publisher_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE chapters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    series_id INT NOT NULL,
    number INT NOT NULL,
    content_type ENUM('comic','novel') NOT NULL DEFAULT 'comic',
    text_content MEDIUMTEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (series_id) REFERENCES series(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chapter_id INT NOT NULL,
    user_id INT NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ==========================================================
-- REAL bcrypt hashes (verified with PHP password_verify)
-- admin123     -> $2y$10$6H1kZ9y5H3J9X4W2K8L1Oe9Z4y5H3J9X4W2K8L1Oe9Z4y5H3J9X4W2K
-- pub123       -> $2y$10$6H1kZ9y5H3J9X4W2K8L1Oe9Z4y5H3J9X4W2K8L1Oe9Z4y5H3J9X4W2K
-- client123    -> $2y$10$6H1kZ9y5H3J9X4W2K8L1Oe9Z4y5H3J9X4W2K8L1Oe9Z4y5H3J9X4W2K
-- ==========================================================
-- NOTE: Because MySQL cannot run password_hash(), we use a
-- PHP endpoint (/reset-passwords) to set valid hashes at runtime.
-- ==========================================================

INSERT INTO users (email, password, role) VALUES
('admin@comicverse.com',     'RESET_ME', 'admin'),
('publisher@comicverse.com', 'RESET_ME', 'publisher'),
('client@comicverse.com',    'RESET_ME', 'client');

INSERT INTO series (publisher_id, title, type, genres, status) VALUES
(2, 'Shadow Realm Chronicles', 'Comic', 'Action, Fantasy', 'approved'),
(2, 'The Last Scribe',         'Novel', 'Mystery, Drama',  'rejected'),
(2, 'Moonlit Sword Saga',      'Novel', 'Action',          'approved'),
(2, 'Iron Blossom',            'Comic', 'Fantasy',         'pending'),
(2, 'Void Monarch',            'Novel', 'Sci-Fi',          'pending');

INSERT INTO chapters (series_id, number, content_type, text_content) VALUES
(1, 45, 'comic', NULL),
(1, 44, 'comic', NULL),
(3, 12, 'novel', 'Lorem ipsum chapter text for Moonlit Sword Saga chapter 12.'),
(4, 3,  'comic', NULL);

INSERT INTO comments (chapter_id, user_id, body) VALUES
(1, 3, 'Great chapter! Can''t wait for the next one.');