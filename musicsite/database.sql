CREATE DATABASE music_db;
USE music_db;

-- Таблица групп
CREATE TABLE groups_music (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    country VARCHAR(100),
    year_created INT
);

-- Таблица альбомов
CREATE TABLE albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT,
    title VARCHAR(100) NOT NULL,
    release_year INT,
    FOREIGN KEY (group_id) REFERENCES groups_music(id)
);
-- Таблица треков
CREATE TABLE tracks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    album_id INT,
    title VARCHAR(100) NOT NULL,
    duration VARCHAR(10),
    FOREIGN KEY (album_id) REFERENCES albums(id)
);

-- Данные групп
INSERT INTO groups_music (name, country, year_created) VALUES
('Linkin Park', 'USA', 1996),
('Metallica', 'USA', 1981),
('Imagine Dragons', 'USA', 2008);

-- Данные альбомов
INSERT INTO albums (group_id, title, release_year) VALUES
(1, 'Hybrid Theory', 2000),
(1, 'Meteora', 2003),
(2, 'Master of Puppets', 1986),
(3, 'Night Visions', 2012);

-- Данные треков
INSERT INTO tracks (album_id, title, duration) VALUES
(1, 'In the End', '3:36'),
(1, 'Crawling', '3:29'),
(2, 'Numb', '3:05'),
(3, 'Battery', '5:12'),
(4, 'Radioactive', '3:06');