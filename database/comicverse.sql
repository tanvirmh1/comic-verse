-- ComicVerse: the single database for the public site, publisher panel and admin panel.
-- WARNING: this drops and recreates comicverse_db.
DROP DATABASE IF EXISTS comicverse_db;
CREATE DATABASE comicverse_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE comicverse_db;
SET NAMES utf8mb4;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(80) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'reader',
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    remember_token VARCHAR(64) NULL,
    remember_expires_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    applicant VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    message VARCHAR(255) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending'
);

CREATE TABLE comics (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(150) NOT NULL UNIQUE,
    title VARCHAR(100) NOT NULL,
    publisher_id INT NULL,
    publisher VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL,
    genres VARCHAR(200) NOT NULL DEFAULT 'Uncategorized',
    description TEXT NOT NULL,
    rating VARCHAR(20) NOT NULL DEFAULT 'New',
    series_status VARCHAR(20) NOT NULL DEFAULT 'Ongoing',
    cover VARCHAR(255) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    FOREIGN KEY (publisher_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE chapters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comic_id INT NOT NULL,
    number INT NOT NULL,
    body MEDIUMTEXT NULL,
    publish_at DATETIME NULL,
    UNIQUE (comic_id, number),
    FOREIGN KEY (comic_id) REFERENCES comics(id) ON DELETE CASCADE
);

CREATE TABLE chapter_pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chapter_id INT NOT NULL,
    path VARCHAR(255) NOT NULL,
    position INT NOT NULL,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
);

CREATE TABLE bookmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    comic_id INT NOT NULL,
    UNIQUE (user_id, comic_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (comic_id) REFERENCES comics(id) ON DELETE CASCADE
);

CREATE TABLE comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    chapter_id INT NOT NULL,
    user_id INT NOT NULL,
    parent_id INT NULL,
    body VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE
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

-- Every demo account uses the password: comic123
INSERT INTO users (full_name, username, email, password, role, status) VALUES
    ('Site Administrator', 'admin', 'admin@comicverse.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'admin', 'active'),
    ('Umbrella Corporation', 'umbrella', 'uc@gmail.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'publisher', 'active'),
    ('Rafid Hossain Rafi', 'rafi420', 'rafi420@gmail.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'reader', 'active'),
    ('Musfiqun Nobi Mahim', 'mahim520', 'mahim520@gmail.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'reader', 'active'),
    ('Shorline', 'shorline', 'shoreline@gmail.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'reader', 'active'),
    ('ufotable Inc', 'ufotable', 'info@ufotable.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'reader', 'active'),
    ('Tanvir Monzur', 'tanvir', 'tanvir@comicverse.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'reader', 'active'),
    ('MD Shadman', 'shadman', 'shadman@comicverse.com', '$2y$10$b7qb9bH9wL.TPmPADNL11O/yBapOPqp94furZdMMxLgK/xm3CD9vy', 'reader', 'suspended');

INSERT INTO applications (applicant, email, message, status) VALUES
    ('ufotable Inc', 'info@ufotable.com', 'I want to publish a dark fantasy and action comic.', 'pending'),
    ('Shorline', 'shoreline@gmail.com', 'Request to upgrade to publisher account.', 'pending');

INSERT INTO comics (slug, title, publisher_id, publisher, type, genres, description, rating, series_status, cover, status) VALUES
    ('eleceed', 'Eleceed', '2', 'Umbrella Corporation', 'Comic', 'Action, Fantasy, Adventure', 'A kind-hearted young man with extraordinary speed meets a powerful secretive figure. Together, they face dangerous opponents and discover the world of awakened abilities.', '4.9 (2k)', 'Ongoing', 'public/images/eleceed/cover.webp', 'approved'),
    ('reborn-as-a-hatchling', 'Reborn As A Hatchling', '2', 'Umbrella Corporation', 'Comic', 'Action, Fantasy, Adventure', 'After 999 years of painful endurance, Imugi can''t wait to finally become a dragon. But after his death with just one year until ascension, he wakes up to find himself reborn as a hatchling with stubby little legs and a squishable cheek to boot! Having never known kindness, he sets out into a world filled with magic and dragons, and with the love and help from those around him, gradually opens the door to his heart. To become a dragon, he will have to take baby steps... and make friends along the way.', '9.5 (1.2k)', 'Ongoing', 'public/images/reborn-as-a-hatchling/cover.webp', 'approved'),
    ('Solo-Max-Level-Newbie', 'Solo Max-Level Newbie', '2', 'Umbrella Corporation', 'Comic', 'Fantasy, Mystery', 'Jinhyuk, a gaming Nutuber, was the only person who saw the ending of the game [Tower of Trials]. However, when the game''s popularity declined, it became difficult for him to continue making a living as a gaming Nutuber. Since he already saw the ending of the game, he was about to quit playing. But that day, [Tower of Trials] became reality, and Jinhyuk, who knew about every single thing in the game, took over everything faster than anyone possibly could!', '4.8 (980)', 'Ongoing', 'public/images/Solo-Max-Level-Newbie/cover.webp', 'approved'),
    ('Overgeared', 'Overgeared', '2', 'Umbrella Corporation', 'Comic', 'Action, Adventure', 'Shin Youngwoo (a.k.a. Greed), an unlucky man in life and a low-level player in the popular VR game “Satisfy,” finds a powerful item that earns him a rare legendary class title: “Pagma’s Successor.” He’s now a skilled blacksmith who can forge unique weapons and equip the game’s most powerful gear. Grid resolves to use his new abilities to achieve fame and fortune, but as his very existence begins to stir up trouble in Satisfy, he realizes that life as a legend may be more than he bargained fo', '4.6 (760)', 'Ongoing', 'public/images/Overgeared/cover.webp', 'approved'),
    ('Reincarnation of the Suicidal Battle God', 'Reincarnation of the Suicidal Battle God', '2', 'Umbrella Corporation', 'Comic', 'Sci-Fi, Action', 'A time travel action fantasy of the strongest of mankind. “Even if the disgusting gods gave me this chance, an opportunity is still an opportunity. Since they want to end up dead, I will kill them.” The last survivor of mankind, Zephyr. The fight with the demons ended in defeat and the gods gave him a chance to go back 10 years in time. The demons who took everything away from humans and the gods who treated humans as beings for sight-seeing. This time, I will tear them to pieces.', '4.5 (540)', 'Ongoing', 'public/images/Reincarnation of the Suicidal Battle God/cover.webp', 'approved'),
    ('Return of The Frozen Player', 'Return of The Frozen Player', '2', 'Umbrella Corporation', 'Novel', 'Romance, Drama', 'When Seo Junho and his companions sacrificed themselves to defeat the frost queen, they thought they were restoring peace to Earth. But after 25 years of being frozen solid, Junho thaws out only to find that nine more floors appeared in his absence, only one of which has been cleared! As the only one who holds the key to clearing the next floor and defrosting his friends, Junho must step up once again. But has this hero been in hibernation too long to take on the world''s fearsome new foes?', '4.9 (2k)', 'Completed', 'public/images/Return of The Frozen Player/cover.webp', 'approved'),
    ('shadow-realm-chronicles', 'Shadow Realm Chronicles', NULL, 'Tanvir', 'Comic', 'Uncategorized', '', 'New', 'Ongoing', NULL, 'approved'),
    ('moonlit-sword-saga', 'Moonlit Sword Saga', NULL, 'Mim', 'Novel', 'Uncategorized', '', 'New', 'Ongoing', NULL, 'approved'),
    ('iron-blossom', 'Iron Blossom', NULL, 'Tanvir', 'Comic', 'Uncategorized', '', 'New', 'Ongoing', NULL, 'pending'),
    ('the-last-scribe', 'The Last Scribe', NULL, 'Nadia', 'Novel', 'Uncategorized', '', 'New', 'Ongoing', NULL, 'rejected'),
    ('neon-samurai', 'Neon Samurai', NULL, 'Sajid', 'Comic', 'Uncategorized', '', 'New', 'Ongoing', NULL, 'approved');

INSERT INTO chapters (comic_id, number, publish_at) VALUES
    (1, 1, '2026-01-01 00:00:00'),
    (2, 1, '2026-01-01 00:00:00'),
    (2, 2, '2026-01-01 00:00:00'),
    (3, 1, '2026-01-01 00:00:00'),
    (4, 1, '2026-01-01 00:00:00'),
    (5, 1, '2026-01-01 00:00:00'),
    (6, 1, '2026-01-01 00:00:00');

INSERT INTO chapter_pages (chapter_id, path, position) VALUES
    (1, 'public/images/eleceed/chapter-1/page-1.webp', 1),
    (1, 'public/images/eleceed/chapter-1/page-2.webp', 2),
    (1, 'public/images/eleceed/chapter-1/page-3.webp', 3),
    (1, 'public/images/eleceed/chapter-1/page-4.webp', 4),
    (1, 'public/images/eleceed/chapter-1/page-5.webp', 5),
    (1, 'public/images/eleceed/chapter-1/page-6.webp', 6),
    (1, 'public/images/eleceed/chapter-1/page-7.webp', 7),
    (1, 'public/images/eleceed/chapter-1/page-8.webp', 8),
    (1, 'public/images/eleceed/chapter-1/page-9.webp', 9),
    (1, 'public/images/eleceed/chapter-1/page-10.webp', 10),
    (1, 'public/images/eleceed/chapter-1/page-11.webp', 11),
    (1, 'public/images/eleceed/chapter-1/page-12.webp', 12),
    (1, 'public/images/eleceed/chapter-1/page-13.webp', 13),
    (1, 'public/images/eleceed/chapter-1/page-14.webp', 14),
    (1, 'public/images/eleceed/chapter-1/page-15.webp', 15),
    (1, 'public/images/eleceed/chapter-1/page-16.webp', 16),
    (1, 'public/images/eleceed/chapter-1/page-17.webp', 17),
    (1, 'public/images/eleceed/chapter-1/page-18.webp', 18),
    (1, 'public/images/eleceed/chapter-1/page-19.webp', 19),
    (1, 'public/images/eleceed/chapter-1/page-20.webp', 20),
    (1, 'public/images/eleceed/chapter-1/page-21.webp', 21),
    (1, 'public/images/eleceed/chapter-1/page-22.webp', 22),
    (1, 'public/images/eleceed/chapter-1/page-23.webp', 23),
    (1, 'public/images/eleceed/chapter-1/page-24.webp', 24),
    (1, 'public/images/eleceed/chapter-1/page-25.webp', 25),
    (1, 'public/images/eleceed/chapter-1/page-26.webp', 26),
    (1, 'public/images/eleceed/chapter-1/page-27.webp', 27),
    (1, 'public/images/eleceed/chapter-1/page-28.webp', 28),
    (1, 'public/images/eleceed/chapter-1/page-29.webp', 29),
    (1, 'public/images/eleceed/chapter-1/page-30.webp', 30),
    (1, 'public/images/eleceed/chapter-1/page-31.webp', 31),
    (1, 'public/images/eleceed/chapter-1/page-32.webp', 32),
    (1, 'public/images/eleceed/chapter-1/page-33.webp', 33),
    (1, 'public/images/eleceed/chapter-1/page-34.webp', 34),
    (1, 'public/images/eleceed/chapter-1/page-35.webp', 35),
    (1, 'public/images/eleceed/chapter-1/page-36.webp', 36),
    (1, 'public/images/eleceed/chapter-1/page-37.webp', 37),
    (1, 'public/images/eleceed/chapter-1/page-38.webp', 38),
    (1, 'public/images/eleceed/chapter-1/page-39.webp', 39),
    (1, 'public/images/eleceed/chapter-1/page-40.webp', 40),
    (1, 'public/images/eleceed/chapter-1/page-41.webp', 41),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/1.webp', 1),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/2.webp', 2),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/3.webp', 3),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/4.webp', 4),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/5.webp', 5),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/6.webp', 6),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/7.webp', 7),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/8.webp', 8),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/9.webp', 9),
    (2, 'public/images/reborn-as-a-hatchling/chapter-1/10.webp', 10),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/1.webp', 1),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/2.webp', 2),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/3.webp', 3),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/4.webp', 4),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/5.webp', 5),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/6.webp', 6),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/7.webp', 7),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/8.webp', 8),
    (3, 'public/images/reborn-as-a-hatchling/chapter-2/9.webp', 9),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/1.webp', 1),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/2.webp', 2),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/3.webp', 3),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/4.webp', 4),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/5.webp', 5),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/6.webp', 6),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/7.webp', 7),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/8.webp', 8),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/9.webp', 9),
    (4, 'public/images/Solo-Max-Level-Newbie/chapter-1/10.webp', 10),
    (5, 'public/images/Overgeared/chapter-1/1.webp', 1),
    (5, 'public/images/Overgeared/chapter-1/2.webp', 2),
    (5, 'public/images/Overgeared/chapter-1/3.webp', 3),
    (5, 'public/images/Overgeared/chapter-1/4.webp', 4),
    (5, 'public/images/Overgeared/chapter-1/5.webp', 5),
    (5, 'public/images/Overgeared/chapter-1/6.webp', 6),
    (5, 'public/images/Overgeared/chapter-1/7.webp', 7),
    (5, 'public/images/Overgeared/chapter-1/8.webp', 8),
    (5, 'public/images/Overgeared/chapter-1/9.webp', 9),
    (5, 'public/images/Overgeared/chapter-1/10.webp', 10),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/1.webp', 1),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/2.webp', 2),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/3.webp', 3),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/4.webp', 4),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/5.webp', 5),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/6.webp', 6),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/7.webp', 7),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/8.webp', 8),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/9.webp', 9),
    (6, 'public/images/Reincarnation of the Suicidal Battle God/chapter-1/10.webp', 10),
    (7, 'public/images/Return of The Frozen Player/chapter-1/1.webp', 1),
    (7, 'public/images/Return of The Frozen Player/chapter-1/2.webp', 2),
    (7, 'public/images/Return of The Frozen Player/chapter-1/3.webp', 3),
    (7, 'public/images/Return of The Frozen Player/chapter-1/4.webp', 4),
    (7, 'public/images/Return of The Frozen Player/chapter-1/5.webp', 5),
    (7, 'public/images/Return of The Frozen Player/chapter-1/6.webp', 6),
    (7, 'public/images/Return of The Frozen Player/chapter-1/7.webp', 7),
    (7, 'public/images/Return of The Frozen Player/chapter-1/8.webp', 8),
    (7, 'public/images/Return of The Frozen Player/chapter-1/9.webp', 9),
    (7, 'public/images/Return of The Frozen Player/chapter-1/10.webp', 10);

INSERT INTO comments (chapter_id, user_id, body) VALUES
    (1, 3, 'Great chapter! Can''t wait for the next one.');

INSERT INTO reports (type, author, target, reason, status) VALUES
    ('comment', 'user_anon42', 'Shadow Realm Ch.12', 'Spam / advertising', 'pending'),
    ('comment', 'dark_knight99', 'Moonlit Sword Ch.30', 'Hate speech', 'pending'),
    ('content', 'Sajid', 'Neon Samurai Ch.5', 'Copyrighted artwork', 'resolved');

INSERT INTO announcements (title, body, featured) VALUES
    ('Season 2 Launch!', 'New comics dropping this Friday. Stay tuned!', 1),
    ('Scheduled Maintenance', 'Site will be down Sunday 2AM - 4AM.', 0);
