CREATE DATABASE IF NOT EXISTS comicverse_db;
USE comicverse_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    status VARCHAR(20) NOT NULL,
    remember_token VARCHAR(64) NULL,
    remember_expires_at DATETIME NULL
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    applicant VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL
);

CREATE TABLE comics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    publisher VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL,
    chapters INT NOT NULL,
    status VARCHAR(20) NOT NULL
);

CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(20) NOT NULL,
    author VARCHAR(100) NOT NULL,
    target VARCHAR(100) NOT NULL,
    reason VARCHAR(100) NOT NULL,
    status VARCHAR(20) NOT NULL
);

CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0
);

INSERT INTO users (full_name, username, email, password, role, status) VALUES
    ('Site Administrator', 'admin', 'admin@comicverse.com', '$2y$10$Z0wMKMu046MGwgNS2hMexulOBfFniHCT68oWYUfbZvYpyFXR6NSzi', 'admin', 'active'),
    ('Rafid Hossain Rafi', 'rafi420', 'rafi420@gmail.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'reader', 'active'),
    ('Musfiqun Nobi Mahim', 'mahim520', 'mahim520@gmail.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'reader', 'active'),
    ('Umbrella Corporation', 'umbrella', 'uc@gmail.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'publisher', 'active'),
    ('Shorline', 'shorline', 'shoreline@gmail.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'publisher', 'pending'),
    ('ufotable Inc', 'ufotable', 'info@ufotable.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'publisher', 'pending'),
    ('Tanvir Monzur', 'tanvir', 'tanvir@comicverse.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'reader', 'active'),
    ('MD Shadman', 'shadman', 'shadman@comicverse.com', '$2y$10$xAHRxKyjO/L3FjAk6IdoFuGlwOG08KnXNPoWKDomr6S0cX6NJwf/i', 'reader', 'suspended');

INSERT INTO applications (applicant, email, message, status) VALUES
    ('ufotable Inc', 'info@ufotable.com', 'I want to publish a dark fantasy and action comic.', 'pending'),
    ('Shorline', 'shoreline@gmail.com', 'Request to upgrade to publisher account.', 'pending');

INSERT INTO comics (title, publisher, type, chapters, status) VALUES
    ('Shadow Realm Chronicles', 'Tanvir', 'Comic', 45, 'approved'),
    ('Moonlit Sword Saga', 'Mim', 'Novel', 120, 'approved'),
    ('Iron Blossom', 'Tanvir', 'Comic', 8, 'pending'),
    ('The Last Scribe', 'Nadia', 'Novel', 3, 'rejected'),
    ('Neon Samurai', 'Sajid', 'Comic', 22, 'approved');

INSERT INTO reports (type, author, target, reason, status) VALUES
    ('comment', 'user_anon42', 'Shadow Realm Ch.12', 'Spam / advertising', 'pending'),
    ('comment', 'dark_knight99', 'Moonlit Sword Ch.30', 'Hate speech', 'pending'),
    ('content', 'Sajid', 'Neon Samurai Ch.5', 'Copyrighted artwork', 'resolved');

INSERT INTO announcements (title, body, featured) VALUES
    ('Season 2 Launch!', 'New comics dropping this Friday. Stay tuned!', 1),
    ('Scheduled Maintenance', 'Site will be down Sunday 2AM - 4AM.', 0);
