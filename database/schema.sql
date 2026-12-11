SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS php_sozh CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE php_sozh;
CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 birth_year SMALLINT UNSIGNED NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS students (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 course TINYINT UNSIGNED NOT NULL,
 average_score DECIMAL(5,2) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT chk_course CHECK (course BETWEEN 1 AND 6),
 CONSTRAINT chk_score CHECK (average_score BETWEEN 0 AND 100)
) ENGINE=InnoDB;
INSERT INTO students (full_name, course, average_score) VALUES
('Айдана Әли', 1, 88.50), ('Нұрлан Омар', 2, 92.00),
('Дана Серік', 3, 95.50), ('Аружан Болат', 2, 84.00),
('Ерасыл Қанат', 4, 79.00);
