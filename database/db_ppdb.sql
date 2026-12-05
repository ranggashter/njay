-- ============================================================
-- PPDB Online - SMK PGRI 2 PONOROGO
-- Database MySQL/MariaDB untuk XAMPP
-- Cara pakai: phpMyAdmin > Import, atau:
--   mysql -u root < database/db_ppdb.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS db_ppdb
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_ppdb;

CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nisn VARCHAR(10) NOT NULL UNIQUE,
    tempat_lahir VARCHAR(50) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    jenis_kelamin VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    asal_sekolah VARCHAR(100) NOT NULL,
    no_hp VARCHAR(15) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,  /* 9 kompetensi keahlian resmi SMK PGRI 2 Ponorogo; legacy RPL/TKJ tetap valid */
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,  /* password_hash(), tidak pernah plaintext */
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Buat admin awal (jangan simpan password di sini; jalankan CLI):
--   php admin_setup.php admin <password-kuat>
