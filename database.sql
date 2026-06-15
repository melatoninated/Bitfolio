-- =========================================================
-- DATABASE PROJECT: BITFOLIO WEB APP
-- Deskripsi: Database aplikasi web review game seperti Letterboxd untuk game
-- Akun demo: username naufal, password password123
-- DBMS: MySQL / phpMyAdmin
-- =========================================================

DROP DATABASE IF EXISTS bitfolio;
CREATE DATABASE bitfolio;
USE bitfolio;

-- =========================================================
-- 1. TABLES
-- =========================================================

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    total_reviews INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE games (
    game_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    cover_image VARCHAR(255) DEFAULT NULL,
    avg_rating DECIMAL(3,2) DEFAULT 0.00,
    review_count INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE genres (
    genre_id INT AUTO_INCREMENT PRIMARY KEY,
    genre_name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE platforms (
    platform_id INT AUTO_INCREMENT PRIMARY KEY,
    platform_name VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE game_genres (
    game_id INT NOT NULL,
    genre_id INT NOT NULL,
    PRIMARY KEY (game_id, genre_id),
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE CASCADE
);

CREATE TABLE game_platforms (
    game_id INT NOT NULL,
    platform_id INT NOT NULL,
    PRIMARY KEY (game_id, platform_id),
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE,
    FOREIGN KEY (platform_id) REFERENCES platforms(platform_id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    rating DECIMAL(3,1) NOT NULL,
    review_text TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (user_id, game_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE
);

CREATE TABLE user_game_status (
    status_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    status ENUM('played', 'playing', 'wishlist', 'backlog', 'dropped') NOT NULL,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE (user_id, game_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE
);

CREATE TABLE game_lists (
    list_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    list_name VARCHAR(100) NOT NULL,
    description TEXT,
    visibility ENUM('public', 'private') DEFAULT 'public',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE game_list_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    list_id INT NOT NULL,
    game_id INT NOT NULL,
    note TEXT,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (list_id, game_id),
    FOREIGN KEY (list_id) REFERENCES game_lists(list_id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(game_id) ON DELETE CASCADE
);

CREATE TABLE review_likes (
    user_id INT NOT NULL,
    review_id INT NOT NULL,
    liked_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, review_id),
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (review_id) REFERENCES reviews(review_id) ON DELETE CASCADE
);

-- =========================================================
-- 2. FUNCTIONS
-- =========================================================

DELIMITER $$

CREATE FUNCTION fn_avg_rating(p_game_id INT)
RETURNS DECIMAL(3,2)
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE hasil DECIMAL(3,2);

    SELECT IFNULL(AVG(rating), 0)
    INTO hasil
    FROM reviews
    WHERE game_id = p_game_id;

    RETURN hasil;
END$$

CREATE FUNCTION fn_user_review_count(p_user_id INT)
RETURNS INT
DETERMINISTIC
READS SQL DATA
BEGIN
    DECLARE jumlah INT;

    SELECT COUNT(*)
    INTO jumlah
    FROM reviews
    WHERE user_id = p_user_id;

    RETURN jumlah;
END$$

DELIMITER ;

-- =========================================================
-- 3. TRIGGERS
-- =========================================================

DELIMITER $$

CREATE TRIGGER trg_before_insert_review
BEFORE INSERT ON reviews
FOR EACH ROW
BEGIN
    IF NEW.rating < 1 OR NEW.rating > 10 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Rating harus berada di antara 1 sampai 10';
    END IF;
END$$

CREATE TRIGGER trg_after_insert_review
AFTER INSERT ON reviews
FOR EACH ROW
BEGIN
    UPDATE games
    SET 
        avg_rating = fn_avg_rating(NEW.game_id),
        review_count = (
            SELECT COUNT(*)
            FROM reviews
            WHERE game_id = NEW.game_id
        )
    WHERE game_id = NEW.game_id;

    UPDATE users
    SET total_reviews = fn_user_review_count(NEW.user_id)
    WHERE user_id = NEW.user_id;
END$$

CREATE TRIGGER trg_before_update_review
BEFORE UPDATE ON reviews
FOR EACH ROW
BEGIN
    IF NEW.rating < 1 OR NEW.rating > 10 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Rating harus berada di antara 1 sampai 10';
    END IF;
END$$

CREATE TRIGGER trg_after_update_review
AFTER UPDATE ON reviews
FOR EACH ROW
BEGIN
    UPDATE games
    SET 
        avg_rating = fn_avg_rating(NEW.game_id),
        review_count = (
            SELECT COUNT(*)
            FROM reviews
            WHERE game_id = NEW.game_id
        )
    WHERE game_id = NEW.game_id;

    IF OLD.game_id <> NEW.game_id THEN
        UPDATE games
        SET 
            avg_rating = fn_avg_rating(OLD.game_id),
            review_count = (
                SELECT COUNT(*)
                FROM reviews
                WHERE game_id = OLD.game_id
            )
        WHERE game_id = OLD.game_id;
    END IF;

    UPDATE users
    SET total_reviews = fn_user_review_count(NEW.user_id)
    WHERE user_id = NEW.user_id;

    IF OLD.user_id <> NEW.user_id THEN
        UPDATE users
        SET total_reviews = fn_user_review_count(OLD.user_id)
        WHERE user_id = OLD.user_id;
    END IF;
END$$

CREATE TRIGGER trg_after_delete_review
AFTER DELETE ON reviews
FOR EACH ROW
BEGIN
    UPDATE games
    SET 
        avg_rating = fn_avg_rating(OLD.game_id),
        review_count = (
            SELECT COUNT(*)
            FROM reviews
            WHERE game_id = OLD.game_id
        )
    WHERE game_id = OLD.game_id;

    UPDATE users
    SET total_reviews = fn_user_review_count(OLD.user_id)
    WHERE user_id = OLD.user_id;
END$$

DELIMITER ;

-- =========================================================
-- 4. VIEWS
-- =========================================================

CREATE VIEW v_game_summary AS
SELECT 
    g.game_id,
    g.title,
    g.description,
    g.cover_image,
    GROUP_CONCAT(DISTINCT ge.genre_name SEPARATOR ', ') AS genres,
    GROUP_CONCAT(DISTINCT p.platform_name SEPARATOR ', ') AS platforms,
    g.avg_rating,
    g.review_count
FROM games g
LEFT JOIN game_genres gg ON g.game_id = gg.game_id
LEFT JOIN genres ge ON gg.genre_id = ge.genre_id
LEFT JOIN game_platforms gp ON g.game_id = gp.game_id
LEFT JOIN platforms p ON gp.platform_id = p.platform_id
GROUP BY g.game_id, g.title, g.description, g.cover_image, g.avg_rating, g.review_count;

CREATE VIEW v_user_activity AS
SELECT 
    u.user_id,
    u.username,
    COUNT(DISTINCT r.review_id) AS total_reviews,
    COUNT(DISTINCT ugs.status_id) AS total_game_status,
    COUNT(DISTINCT gl.list_id) AS total_lists
FROM users u
LEFT JOIN reviews r ON u.user_id = r.user_id
LEFT JOIN user_game_status ugs ON u.user_id = ugs.user_id
LEFT JOIN game_lists gl ON u.user_id = gl.user_id
GROUP BY u.user_id, u.username;

-- =========================================================
-- 5. DUMMY DATA
-- =========================================================

INSERT INTO users (username, email, password_hash, role) VALUES
('naufal', 'naufal@email.com', '$2y$12$Fx/wrduNOCAZvT9I9wbJIeeUBKPzpIkcfcw6Jz0eunuvCnC.M69py', 'admin'),
('raka', 'raka@email.com', '$2y$12$Fx/wrduNOCAZvT9I9wbJIeeUBKPzpIkcfcw6Jz0eunuvCnC.M69py', 'user'),
('salsa', 'salsa@email.com', '$2y$12$Fx/wrduNOCAZvT9I9wbJIeeUBKPzpIkcfcw6Jz0eunuvCnC.M69py', 'user'),
('dimas', 'dimas@email.com', '$2y$12$Fx/wrduNOCAZvT9I9wbJIeeUBKPzpIkcfcw6Jz0eunuvCnC.M69py', 'user'),
('alya', 'alya@email.com', '$2y$12$Fx/wrduNOCAZvT9I9wbJIeeUBKPzpIkcfcw6Jz0eunuvCnC.M69py', 'user');

INSERT INTO games (title, description) VALUES
('Elden Ring', 'Game action RPG open world dengan dunia fantasi gelap.'),
('Stardew Valley', 'Game farming simulation dengan elemen sosial dan eksplorasi.'),
('Minecraft', 'Game sandbox untuk membangun, eksplorasi, dan bertahan hidup.'),
('Hades', 'Game roguelike action dengan cerita mitologi Yunani.'),
('The Witcher 3', 'Game RPG open world dengan cerita mendalam.'),
('Valorant', 'Game tactical shooter berbasis tim.'),
('Hollow Knight', 'Game metroidvania dengan dunia bawah tanah yang luas.'),
('Cyberpunk 2077', 'Game RPG futuristik dengan dunia kota Night City.'),
('Terraria', 'Game sandbox 2D dengan eksplorasi dan crafting.'),
('Celeste', 'Game platformer tentang pendakian gunung dan perjuangan pribadi.'),
('Pokemon Legends: Arceus', 'Game action RPG petualangan di wilayah Hisui dengan eksplorasi terbuka, riset Pokedex, dan sistem menangkap Pokemon yang lebih bebas.'),
('Pokemon Scarlet', 'Game RPG open world di wilayah Paldea dengan tiga jalur cerita utama dan eksplorasi bebas.'),
('Pokemon Violet', 'Game RPG open world di wilayah Paldea dengan nuansa futuristik dan petualangan akademi.'),
('Pokemon Sword', 'Game RPG petualangan di wilayah Galar dengan gym challenge dan Wild Area.'),
('Pokemon Shield', 'Game RPG petualangan di wilayah Galar dengan monster eksklusif dan perjalanan menjadi Champion.'),
('Pokemon Brilliant Diamond', 'Remake RPG klasik wilayah Sinnoh dengan visual modern dan sistem pertarungan turn-based.'),
('Balatro', 'Game roguelike deck-building bertema poker dengan kombinasi kartu, joker, multiplier, dan strategi skor tinggi yang sangat adiktif.');

UPDATE games SET cover_image = CASE title
    WHEN 'Elden Ring' THEN 'eldenring.jpg'
    WHEN 'Stardew Valley' THEN 'stardewvalley.jpg'
    WHEN 'Minecraft' THEN 'minecraft.webp'
    WHEN 'Hades' THEN 'hades.jpg'
    WHEN 'The Witcher 3' THEN 'thewitcher3.jpg'
    WHEN 'Valorant' THEN 'valorant.png'
    WHEN 'Hollow Knight' THEN 'hollowknight.jpg'
    WHEN 'Cyberpunk 2077' THEN 'cyberpunk2077.jpg'
    WHEN 'Terraria' THEN 'terraria.jpg'
    WHEN 'Celeste' THEN 'celeste.jpg'
    WHEN 'Pokemon Legends: Arceus' THEN 'pokemonlegendsarceus.jpg'
    WHEN 'Pokemon Scarlet' THEN 'pokemonscarlet.jpg'
    WHEN 'Pokemon Violet' THEN 'pokemonviolet.jpg'
    WHEN 'Pokemon Sword' THEN 'pokemonsword.jpg'
    WHEN 'Pokemon Shield' THEN 'pokemonshield.jpg'
    WHEN 'Pokemon Brilliant Diamond' THEN 'pokemonbrilliantdiamond.jpg'
    WHEN 'Balatro' THEN 'balatro.jpg'
    ELSE cover_image
END;

INSERT INTO genres (genre_name) VALUES
('RPG'),
('Action'),
('Adventure'),
('Simulation'),
('Sandbox'),
('Shooter'),
('Platformer'),
('Roguelike'),
('Open World'),
('Indie'),
('Deckbuilder');

INSERT INTO platforms (platform_name) VALUES
('PC'),
('PlayStation'),
('Xbox'),
('Nintendo Switch'),
('Mobile');

INSERT INTO game_genres (game_id, genre_id) VALUES
(1,1), (1,2), (1,9),
(2,4), (2,10),
(3,5), (3,3),
(4,2), (4,8),
(5,1), (5,9),
(6,6), (6,2),
(7,3), (7,7),
(8,1), (8,9),
(9,5), (9,3),
(10,7), (10,10),
(11,1), (11,2), (11,3), (11,9),
(12,1), (12,3), (12,9),
(13,1), (13,3), (13,9),
(14,1), (14,3),
(15,1), (15,3),
(16,1), (16,3),
(17,8), (17,10), (17,11);

INSERT INTO game_platforms (game_id, platform_id) VALUES
(1,1), (1,2), (1,3),
(2,1), (2,4), (2,5),
(3,1), (3,2), (3,3), (3,4), (3,5),
(4,1), (4,2), (4,4),
(5,1), (5,2), (5,3), (5,4),
(6,1),
(7,1), (7,2), (7,4),
(8,1), (8,2), (8,3),
(9,1), (9,4), (9,5),
(10,1), (10,2), (10,4),
(11,4),
(12,4),
(13,4),
(14,4),
(15,4),
(16,4),
(17,1), (17,2), (17,3), (17,4), (17,5);

INSERT INTO reviews (user_id, game_id, rating, review_text) VALUES
(1, 1, 9.5, 'Dunia sangat luas dan menantang.'),
(1, 2, 8.5, 'Game santai yang cocok dimainkan lama.'),
(2, 1, 9.0, 'Sulit tapi sangat memuaskan.'),
(2, 6, 8.0, 'Seru dimainkan bersama teman.'),
(3, 3, 9.0, 'Kreativitasnya hampir tidak terbatas.'),
(3, 10, 9.2, 'Platformer yang emosional dan menantang.'),
(4, 4, 8.8, 'Gameplay cepat dan ceritanya menarik.'),
(4, 5, 9.3, 'Salah satu RPG terbaik.'),
(5, 7, 9.1, 'Atmosfer dan eksplorasinya bagus.'),
(5, 8, 8.0, 'Dunia futuristiknya menarik.'),
(1, 11, 9.7, 'Legends Arceus terasa segar karena eksplorasi dan cara menangkap Pokemon dibuat lebih aktif.'),
(2, 11, 9.4, 'Hisui punya atmosfer yang beda dan loop riset Pokedex-nya bikin nagih.'),
(3, 11, 9.6, 'Salah satu eksperimen Pokemon paling berhasil, terutama karena rasa petualangannya kuat.'),
(4, 12, 8.4, 'Open world Paldea seru untuk eksplorasi walau performanya masih terasa kurang stabil.'),
(5, 13, 8.2, 'Konsep open world dan cerita sekolahnya menarik, cocok untuk pemain Pokemon modern.'),
(1, 14, 8.6, 'Galar punya presentasi gym battle yang keren dan mudah dimainkan.'),
(2, 15, 8.5, 'Petualangan klasik Pokemon dengan Wild Area yang cukup menyenangkan.'),
(3, 16, 8.7, 'Remake Sinnoh yang nyaman untuk nostalgia dan tetap solid sebagai RPG turn-based.'),
(4, 17, 9.6, 'Loop roguelike-nya sederhana tapi susah berhenti, tiap joker bisa mengubah cara main total.'),
(5, 17, 9.4, 'Balatro terasa elegan karena mekaniknya kecil, cepat, dan selalu bikin ingin satu run lagi.');

INSERT INTO user_game_status (user_id, game_id, status) VALUES
(1, 1, 'played'),
(1, 3, 'wishlist'),
(2, 6, 'playing'),
(2, 5, 'backlog'),
(3, 10, 'played'),
(4, 4, 'played'),
(5, 7, 'played'),
(5, 2, 'wishlist'),
(1, 11, 'played'),
(2, 11, 'played'),
(3, 12, 'playing'),
(4, 13, 'wishlist'),
(5, 16, 'backlog'),
(4, 17, 'played'),
(5, 17, 'playing');

INSERT INTO game_lists (user_id, list_name, description) VALUES
(1, 'Game RPG Favorit', 'Kumpulan game RPG terbaik menurut saya.'),
(2, 'Game yang Ingin Dimainkan', 'Daftar backlog untuk dimainkan nanti.'),
(3, 'Game Indie Bagus', 'Game indie yang layak dicoba.');

INSERT INTO game_list_items (list_id, game_id, note) VALUES
(1, 1, 'Combat dan dunianya sangat bagus.'),
(1, 5, 'Cerita dan quest-nya kuat.'),
(2, 5, 'Belum sempat dimainkan.'),
(2, 8, 'Ingin dicoba setelah update.'),
(3, 2, 'Santai dan menyenangkan.'),
(3, 10, 'Platformer dengan cerita bagus.'),
(1, 11, 'Eksperimen Pokemon paling fresh.'),
(2, 12, 'Open world Pokemon untuk dicoba.'),
(2, 13, 'Versi alternatif Paldea.'),
(3, 16, 'Nostalgia Sinnoh.'),
(3, 17, 'Deckbuilder kecil yang bahaya untuk waktu luang.');

INSERT INTO review_likes (user_id, review_id) VALUES
(2, 1),
(3, 1),
(1, 4),
(5, 6),
(4, 10);

-- =========================================================
-- 6. COMPLEX QUERIES UNTUK DEMO
-- =========================================================

-- Query 1: Menampilkan game dengan genre, platform, rating, dan jumlah review
SELECT 
    g.title,
    GROUP_CONCAT(DISTINCT ge.genre_name SEPARATOR ', ') AS genres,
    GROUP_CONCAT(DISTINCT p.platform_name SEPARATOR ', ') AS platforms,
    g.avg_rating,
    g.review_count
FROM games g
JOIN game_genres gg ON g.game_id = gg.game_id
JOIN genres ge ON gg.genre_id = ge.genre_id
JOIN game_platforms gp ON g.game_id = gp.game_id
JOIN platforms p ON gp.platform_id = p.platform_id
GROUP BY g.game_id, g.title, g.avg_rating, g.review_count
ORDER BY g.avg_rating DESC;

-- Query 2: Menampilkan user yang rating rata-ratanya di atas rata-rata seluruh rating
SELECT 
    u.username,
    AVG(r.rating) AS rata_rata_rating
FROM users u
JOIN reviews r ON u.user_id = r.user_id
GROUP BY u.user_id, u.username
HAVING AVG(r.rating) > (
    SELECT AVG(rating)
    FROM reviews
);

-- Query 3: Menampilkan game yang masuk wishlist atau backlog
SELECT 
    g.title,
    COUNT(ugs.status_id) AS jumlah_disimpan
FROM games g
JOIN user_game_status ugs ON g.game_id = ugs.game_id
WHERE ugs.status IN ('wishlist', 'backlog')
GROUP BY g.game_id, g.title
ORDER BY jumlah_disimpan DESC;

-- Query 4: Menampilkan review yang mendapat like
SELECT 
    r.review_id,
    u.username,
    g.title,
    r.rating,
    r.review_text,
    COUNT(rl.user_id) AS total_likes
FROM reviews r
JOIN users u ON r.user_id = u.user_id
JOIN games g ON r.game_id = g.game_id
LEFT JOIN review_likes rl ON r.review_id = rl.review_id
GROUP BY r.review_id, u.username, g.title, r.rating, r.review_text
HAVING total_likes > 0
ORDER BY total_likes DESC;

-- =========================================================
-- 7. CONTOH QUERY UNTUK MENGUJI VIEW, FUNCTION, DAN TRIGGER
-- =========================================================

-- Melihat view ringkasan game
SELECT * FROM v_game_summary;

-- Melihat view aktivitas user
SELECT * FROM v_user_activity;

-- Menguji function rata-rata rating game dengan game_id 1
SELECT fn_avg_rating(1) AS rata_rata_rating_elden_ring;

-- Menguji function jumlah review user dengan user_id 1
SELECT fn_user_review_count(1) AS jumlah_review_user_1;

-- Menguji trigger validasi rating. Query ini akan error karena rating lebih dari 10.
-- Hapus tanda komentar di bawah ini jika ingin mendemokan error trigger.
-- INSERT INTO reviews (user_id, game_id, rating, review_text)
-- VALUES (1, 4, 12.0, 'Rating ini sengaja salah untuk menguji trigger.');

-- Menguji trigger update otomatis avg_rating dan review_count.
-- Query ini valid dan akan mengubah avg_rating serta review_count pada tabel games.
-- Hapus tanda komentar di bawah ini jika ingin mendemokan update otomatis.
-- INSERT INTO reviews (user_id, game_id, rating, review_text)
-- VALUES (2, 2, 9.0, 'Review tambahan untuk menguji trigger update otomatis.');
