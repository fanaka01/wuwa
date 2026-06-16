-- ========================================
-- DATABASE WUTHERING WAVES
-- Nama Database: db_wuwa
-- ========================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS db_wuwa;
USE db_wuwa;

-- ========================================
-- TABEL 1: users (untuk login/register)
-- ========================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- TABEL 2: user_favorites (untuk menyimpan favorit karakter)
-- ========================================
CREATE TABLE IF NOT EXISTS user_favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    karakter_name VARCHAR(100) NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorite (user_id, karakter_name)
);

-- ========================================
-- TABEL 3: karakter_comments (untuk komentar & rating karakter)
-- ========================================
CREATE TABLE IF NOT EXISTS karakter_comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karakter_name VARCHAR(100) NOT NULL,
    user_id INT,
    username VARCHAR(50),
    rating INT CHECK (rating >= 1 AND rating <= 5),
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- DATA CONTOH (opsional)
-- ========================================

-- Insert contoh user (password: admin123)
-- password hash untuk "admin123" = $2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
INSERT INTO users (username, email, password) VALUES
('admin', 'admin@wuwa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi')
ON DUPLICATE KEY UPDATE id = id;

-- Insert contoh komentar
INSERT INTO karakter_comments (karakter_name, username, rating, comment) VALUES
('Jinhsi', 'admin', 5, 'Karakter ini sangat OP! Damage gila!'),
('Changli', 'admin', 5, 'Desain karakter terbaik, skill keren abis!'),
('Camellya', 'admin', 4, 'Misterius tapi mematikan, suka banget!')
ON DUPLICATE KEY UPDATE id = id;

-- ========================================
-- SELESAI
-- ========================================