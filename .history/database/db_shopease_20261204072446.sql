-- ==========================================================
-- ShopEase – Pertemuan 11: Authentication
-- Database db_shopease dan tabel users sesuai HOL Authentication.
-- Jalankan di phpMyAdmin (tab SQL) atau MySQL client.
-- ==========================================================

CREATE DATABASE IF NOT EXISTS db_shopease;
USE db_shopease;

CREATE TABLE IF NOT EXISTS users (
    id_user    INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(100) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,
    role       ENUM('customer', 'admin', 'operator') NOT NULL DEFAULT 'customer',
    phone      VARCHAR(20),
    address    TEXT,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------
-- Akun demo. Semua password: shopease123 (disimpan sebagai hash bcrypt).
-- id_user 3–5 sengaja disamakan dengan data contoh keranjang dan
-- pesanan yang masih berupa array di Model.
--
-- Cara sesuai HOL (alternatif): daftar lewat /register, lalu ubah role:
--   UPDATE users SET role = 'admin'    WHERE email = 'admin@shopease.test';
--   UPDATE users SET role = 'operator' WHERE email = 'operator@shopease.test';
-- ----------------------------------------------------------
INSERT INTO users (id_user, name, email, password, role, phone, address, created_at, updated_at) VALUES
(1, 'Admin ShopEase',  'admin@shopease.test',    '$2y$10$v05w4QMVAkpgg85dkkRAIOgz9hIuQDjoh.jppkurjXUfXc9CPqIpC', 'admin',    '081200000001', 'Kantor ShopEase, Surabaya',     NOW(), NOW()),
(2, 'Operator Gudang', 'operator@shopease.test', '$2y$10$v05w4QMVAkpgg85dkkRAIOgz9hIuQDjoh.jppkurjXUfXc9CPqIpC', 'operator', '081200000002', 'Gudang ShopEase, Surabaya',     NOW(), NOW()),
(3, 'Rina Lestari',    'rina@shopease.test',     '$2y$10$v05w4QMVAkpgg85dkkRAIOgz9hIuQDjoh.jppkurjXUfXc9CPqIpC', 'customer', '081311112222', 'Jl. Melati No. 12, Surakarta', NOW(), NOW()),
(4, 'Bima Pratama',    'bima@shopease.test',     '$2y$10$v05w4QMVAkpgg85dkkRAIOgz9hIuQDjoh.jppkurjXUfXc9CPqIpC', 'customer', '085733334444', 'Jl. Kenanga No. 4, Yogyakarta', NOW(), NOW()),
(5, 'Sari Wulandari',  'sari@shopease.test',     '$2y$10$v05w4QMVAkpgg85dkkRAIOgz9hIuQDjoh.jppkurjXUfXc9CPqIpC', 'customer', '087855556666', 'Jl. Anggrek No. 9, Semarang',   NOW(), NOW());
