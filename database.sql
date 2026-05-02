-- Database schema for SIRESA
CREATE DATABASE IF NOT EXISTS siresa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE siresa;

CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    foto_profil VARCHAR(255) DEFAULT NULL,
    role ENUM('admin', 'pelanggan', 'auditor') NOT NULL DEFAULT 'pelanggan'
);

CREATE TABLE IF NOT EXISTS assets (
    id_asset INT AUTO_INCREMENT PRIMARY KEY,
    nama_asset VARCHAR(150) NOT NULL,
    tipe VARCHAR(100) NOT NULL,
    harga_per_slot DECIMAL(12,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS reservations (
    id_res INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_asset INT NOT NULL,
    tgl_reservasi DATE NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    status ENUM('pending', 'approved', 'cancel') NOT NULL DEFAULT 'pending',
    approved_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_asset) REFERENCES assets(id_asset) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id_user) ON DELETE SET NULL
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@siresa.local', '$2y$10$ItgeZZNBakPvybxF4LWwh.ntzvrogWl2T5pOANjOU8w8LwSA/rTFG', 'admin'),
('customer', 'customer@siresa.local', '$2y$10$ItgeZZNBakPvybxF4LWwh.ntzvrogWl2T5pOANjOU8w8LwSA/rTFG', 'pelanggan'),
('auditor', 'auditor@siresa.local', '$2y$10$ItgeZZNBakPvybxF4LWwh.ntzvrogWl2T5pOANjOU8w8LwSA/rTFG', 'auditor');

INSERT INTO assets (nama_asset, tipe, harga_per_slot) VALUES
('Kamar Deluxe dengan 1 Tempat Tidur King', 'Hotel', 350000.00),
('Kamar Deluxe dengan 2 Tempat Tidur Single', 'Hotel', 350000.00),
('Kamar Deluxe Executive dengan 1 Tempat Tidur King', 'Hotel', 250000.00),
('Kamar Deluxe Executive dengan 2 Tempat Tidur Single', 'Hotel', 250000.00);
