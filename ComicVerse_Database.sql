CREATE DATABASE IF NOT EXISTS comicverse_db;
USE comicverse_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL UNIQUE,
    username VARCHAR(80) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- One row means: this user bookmarked this comic.
CREATE TABLE IF NOT EXISTS bookmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    comic_id VARCHAR(150) NOT NULL,
    UNIQUE (user_id, comic_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Titles used by the search dropdown. id must match the id in app.js.
CREATE TABLE IF NOT EXISTS comics (
    id VARCHAR(150) PRIMARY KEY,
    title VARCHAR(200) NOT NULL
);

INSERT IGNORE INTO comics (id, title) VALUES
    ('eleceed', 'Eleceed'),
    ('reborn-as-a-hatchling', 'Reborn As A Hatchling'),
    ('Solo-Max-Level-Newbie', 'Solo Max-Level Newbie'),
    ('Overgeared', 'Overgeared'),
    ('Reincarnation of the Suicidal Battle God', 'Reincarnation of the Suicidal Battle God'),
    ('Return of The Frozen Player', 'Return of The Frozen Player');
