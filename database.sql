-- Jalankan file ini di phpMyAdmin atau MySQL

CREATE DATABASE IF NOT EXISTS db_tokobaju;
USE db_tokobaju;

CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     VARCHAR(10) NOT NULL DEFAULT 'user'
);

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nama        VARCHAR(100) NOT NULL,
    harga       INT NOT NULL,
    stok        INT NOT NULL DEFAULT 0,
    deskripsi   TEXT,
    gambar      VARCHAR(255) DEFAULT 'default.jpg'
);

CREATE TABLE orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT NOT NULL,
    total       INT NOT NULL,
    alamat      TEXT NOT NULL,
    status      VARCHAR(20) DEFAULT 'pending',
    tanggal     DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    order_id    INT NOT NULL,
    product_id  INT NOT NULL,
    nama_produk VARCHAR(100),
    harga       INT NOT NULL,
    qty         INT NOT NULL
);

-- Akun admin default, password: admin123
INSERT INTO users (username, password, role)
VALUES ('admin', '$2y$10$abcdefghijklmnopqrstuuVGZzKMnPmHs7AT4qbMmEYPJqFvI3iMi', 'admin');

-- Catatan: hash di atas mungkin tidak valid.
-- Jalankan file buat_admin.php sekali untuk membuat akun admin yang benar.
