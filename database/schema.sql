-- ============================================================================
-- Aplikasi Pencatatan Keuangan (Cash Flow Management)
-- Database Schema - MySQL 8 / MariaDB, InnoDB, utf8mb4
-- Normalisasi: 3NF
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `cashflow_app`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `cashflow_app`;

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- Tabel: users
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'Hashed with password_hash() BCRYPT/ARGON2ID',
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `avatar` VARCHAR(255) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` DATETIME DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: password_resets (fitur Forgot Password)
-- ----------------------------------------------------------------------------
CREATE TABLE `password_resets` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_pwreset_user` (`user_id`),
  KEY `idx_pwreset_token` (`token`),
  CONSTRAINT `fk_pwreset_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: categories
-- user_id NULL = kategori default/global (dibuat sistem), diisi = kategori milik user
-- ----------------------------------------------------------------------------
CREATE TABLE `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `name` VARCHAR(100) NOT NULL,
  `type` ENUM('income', 'expense') NOT NULL,
  `icon` VARCHAR(50) DEFAULT 'bi-tag',
  `color` VARCHAR(20) DEFAULT '#6c757d',
  `is_default` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_categories_user` (`user_id`),
  KEY `idx_categories_type` (`type`),
  UNIQUE KEY `uq_category_per_user` (`user_id`, `name`, `type`),
  CONSTRAINT `fk_categories_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: income (Uang Masuk)
-- ----------------------------------------------------------------------------
CREATE TABLE `income` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `transaction_date` DATE NOT NULL,
  `amount` DECIMAL(15,2) NOT NULL,
  `source` VARCHAR(150) NOT NULL COMMENT 'Sumber dana',
  `description` TEXT DEFAULT NULL,
  `payment_method` ENUM('cash','bank_transfer','e_wallet','credit_card','other') NOT NULL DEFAULT 'cash',
  `status` ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
  `proof_file` VARCHAR(255) DEFAULT NULL COMMENT 'Path bukti transaksi (image/pdf)',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_income_user` (`user_id`),
  KEY `idx_income_category` (`category_id`),
  KEY `idx_income_date` (`transaction_date`),
  KEY `idx_income_user_date` (`user_id`, `transaction_date`),
  CONSTRAINT `fk_income_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_income_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: expenses (Uang Keluar)
-- ----------------------------------------------------------------------------
CREATE TABLE `expenses` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `transaction_date` DATE NOT NULL,
  `amount` DECIMAL(15,2) NOT NULL,
  `destination` VARCHAR(150) NOT NULL COMMENT 'Tujuan pengeluaran',
  `description` TEXT DEFAULT NULL,
  `payment_method` ENUM('cash','bank_transfer','e_wallet','credit_card','other') NOT NULL DEFAULT 'cash',
  `status` ENUM('pending','completed','cancelled') NOT NULL DEFAULT 'completed',
  `proof_file` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_expenses_user` (`user_id`),
  KEY `idx_expenses_category` (`category_id`),
  KEY `idx_expenses_date` (`transaction_date`),
  KEY `idx_expenses_user_date` (`user_id`, `transaction_date`),
  CONSTRAINT `fk_expenses_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_expenses_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: bill_reminders (Pengingat Tagihan)
-- ----------------------------------------------------------------------------
CREATE TABLE `bill_reminders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `amount` DECIMAL(15,2) DEFAULT NULL,
  `due_date` DATE NOT NULL,
  `repeat_type` ENUM('none','weekly','monthly','yearly') NOT NULL DEFAULT 'none',
  `is_paid` TINYINT(1) NOT NULL DEFAULT 0,
  `notes` TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY `idx_reminders_user` (`user_id`),
  KEY `idx_reminders_due` (`due_date`),
  CONSTRAINT `fk_reminders_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: notifications
-- ----------------------------------------------------------------------------
CREATE TABLE `notifications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `message` VARCHAR(255) NOT NULL,
  `type` ENUM('info','warning','success','danger') NOT NULL DEFAULT 'info',
  `is_read` TINYINT(1) NOT NULL DEFAULT 0,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_notif_user` (`user_id`),
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Tabel: activity_logs (audit trail / keamanan)
-- ----------------------------------------------------------------------------
CREATE TABLE `activity_logs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `action` VARCHAR(100) NOT NULL,
  `description` VARCHAR(255) DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `idx_logs_user` (`user_id`),
  CONSTRAINT `fk_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================================
-- SEED DATA
-- ============================================================================

-- Password default untuk kedua akun di bawah: "Admin123!" (sudah di-hash BCRYPT)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@cashflow.local', '$2y$10$J/4Dn.dKGi41xG2XNOwU0..efQd5TEn4jgek2ksF6HvTgImMYB.EK', 'admin'),
('Demo User', 'user@cashflow.local', '$2y$10$J/4Dn.dKGi41xG2XNOwU0..efQd5TEn4jgek2ksF6HvTgImMYB.EK', 'user');

-- Kategori default global (user_id NULL, is_default 1)
INSERT INTO `categories` (`user_id`, `name`, `type`, `icon`, `color`, `is_default`) VALUES
(NULL, 'Gaji', 'income', 'bi-cash-stack', '#198754', 1),
(NULL, 'Bonus', 'income', 'bi-gift', '#20c997', 1),
(NULL, 'Penjualan', 'income', 'bi-shop', '#0dcaf0', 1),
(NULL, 'Investasi', 'income', 'bi-graph-up-arrow', '#0d6efd', 1),
(NULL, 'Hadiah', 'income', 'bi-award', '#6610f2', 1),
(NULL, 'Lainnya', 'income', 'bi-three-dots', '#6c757d', 1),
(NULL, 'Makan', 'expense', 'bi-cup-hot', '#fd7e14', 1),
(NULL, 'Transportasi', 'expense', 'bi-car-front', '#ffc107', 1),
(NULL, 'Belanja', 'expense', 'bi-bag', '#d63384', 1),
(NULL, 'Tagihan', 'expense', 'bi-receipt', '#dc3545', 1),
(NULL, 'Cicilan', 'expense', 'bi-credit-card', '#e83e8c', 1),
(NULL, 'Hiburan', 'expense', 'bi-controller', '#6f42c1', 1),
(NULL, 'Pendidikan', 'expense', 'bi-book', '#0d6efd', 1),
(NULL, 'Kesehatan', 'expense', 'bi-heart-pulse', '#198754', 1),
(NULL, 'Lainnya', 'expense', 'bi-three-dots', '#6c757d', 1);
