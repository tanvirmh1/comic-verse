-- database.sql : ComicVerse Admin Panel
-- Run this once in the SQL tab of phpMyAdmin.

CREATE DATABASE IF NOT EXISTS comicverse_db;
USE comicverse_db;

CREATE TABLE users (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    name   VARCHAR(100) NOT NULL,
    email  VARCHAR(100) NOT NULL UNIQUE,
    role   VARCHAR(20)  NOT NULL,   -- reader / publisher
    status VARCHAR(20)  NOT NULL    -- active / pending / suspended / banned
);

CREATE TABLE applications (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    applicant VARCHAR(100) NOT NULL,
    email     VARCHAR(100) NOT NULL,
    message   VARCHAR(255) NOT NULL,
    status    VARCHAR(20)  NOT NULL  -- pending / approved / rejected
);

CREATE TABLE comics (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    title     VARCHAR(100) NOT NULL,
    publisher VARCHAR(100) NOT NULL,
    type      VARCHAR(20)  NOT NULL, -- Comic / Novel
    chapters  INT          NOT NULL,
    status    VARCHAR(20)  NOT NULL  -- pending / approved / rejected
);

CREATE TABLE reports (
    id     INT AUTO_INCREMENT PRIMARY KEY,
    type   VARCHAR(20)  NOT NULL,    -- comment / content
    author VARCHAR(100) NOT NULL,
    target VARCHAR(100) NOT NULL,
    reason VARCHAR(100) NOT NULL,
    status VARCHAR(20)  NOT NULL     -- pending / resolved
);

CREATE TABLE announcements (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    title    VARCHAR(100) NOT NULL,
    body     TEXT         NOT NULL,
    featured TINYINT(1)   NOT NULL DEFAULT 0
);

INSERT INTO users (name, email, role, status) VALUES
    ('Rafid Hossain Rafi',  'rafi420@gmail.com',      'reader',    'active'),
    ('Musfiqun Nobi Mahim', 'mahim520@gmail.com',     'reader',    'active'),
    ('Umbrella Corporation','uc@gmail.com',           'publisher', 'active'),
    ('Shorline',            'shoreline@gmail.com',    'publisher', 'pending'),
    ('ufotable Inc',        'info@ufotable.com',      'publisher', 'pending'),
    ('Tanvir Monzur',       'tanvir@comicverse.com',  'reader',    'active'),
    ('MD Shadman',          'shadman@comicverse.com', 'reader',    'suspended');

INSERT INTO applications (applicant, email, message, status) VALUES
    ('ufotable Inc', 'info@ufotable.com',   'I want to publish a dark fantasy and action comic.', 'pending'),
    ('Shorline',     'shoreline@gmail.com', 'Request to upgrade to publisher account.',           'pending');

INSERT INTO comics (title, publisher, type, chapters, status) VALUES
    ('Shadow Realm Chronicles', 'Tanvir', 'Comic', 45,  'approved'),
    ('Moonlit Sword Saga',      'Mim',    'Novel', 120, 'approved'),
    ('Iron Blossom',            'Tanvir', 'Comic', 8,   'pending'),
    ('The Last Scribe',         'Nadia',  'Novel', 3,   'rejected'),
    ('Neon Samurai',            'Sajid',  'Comic', 22,  'approved');

INSERT INTO reports (type, author, target, reason, status) VALUES
    ('comment', 'user_anon42',   'Shadow Realm Ch.12', 'Spam / advertising',  'pending'),
    ('comment', 'dark_knight99', 'Moonlit Sword Ch.30','Hate speech',         'pending'),
    ('content', 'Sajid',         'Neon Samurai Ch.5',  'Copyrighted artwork', 'resolved');

INSERT INTO announcements (title, body, featured) VALUES
    ('Season 2 Launch!',      'New comics dropping this Friday. Stay tuned!', 1),
    ('Scheduled Maintenance', 'Site will be down Sunday 2AM - 4AM.',          0);
