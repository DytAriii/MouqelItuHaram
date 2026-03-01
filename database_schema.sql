-- ============================================
-- DATABASE SCHEMA UNTUK TO-DO LIST
-- ============================================
-- Buat database baru
CREATE DATABASE IF NOT EXISTS `todolist_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `todolist_db`;

-- ============================================
-- TABEL USER
-- ============================================
-- Menyimpan data pengguna yang terdaftar
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABEL CATEGORY
-- ============================================
-- Menyimpan kategori untuk mengelompokkan task
CREATE TABLE `categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `name` VARCHAR(50) NOT NULL,
  `color` VARCHAR(7) DEFAULT '#3498db',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- TABEL TASK
-- ============================================
-- Menyimpan task/tugas dari user
CREATE TABLE `tasks` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `category_id` INT(11) DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT,
  `status` ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
  `priority` ENUM('low', 'medium', 'high') DEFAULT 'medium',
  `due_date` DATE DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- DATA SAMPLE (OPSIONAL)
-- ============================================
-- Insert sample user (password: password123)
INSERT INTO `users` (`username`, `email`, `password`) VALUES
('demo_user', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample categories
INSERT INTO `categories` (`user_id`, `name`, `color`) VALUES
(1, 'Pekerjaan', '#e74c3c'),
(1, 'Pribadi', '#3498db'),
(1, 'Belajar', '#2ecc71');

-- Insert sample tasks
INSERT INTO `tasks` (`user_id`, `category_id`, `title`, `description`, `status`, `priority`, `due_date`) VALUES
(1, 1, 'Selesaikan laporan bulanan', 'Buat laporan keuangan bulan ini', 'pending', 'high', '2026-03-15'),
(1, 2, 'Belanja kebutuhan rumah', 'Beli beras, minyak, dan sayuran', 'pending', 'medium', '2026-03-05'),
(1, 3, 'Belajar PHP Procedural', 'Pahami prepared statement dan CRUD', 'in_progress', 'high', '2026-03-10');
