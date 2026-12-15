CREATE DATABASE IF NOT EXISTS matchamood
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE matchamood;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT '',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produk (nama, harga, deskripsi, gambar)
SELECT 'Matcha Latte', 22000, 'Matcha creamy dengan susu segar.', 'images/matchalatte.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama='Matcha Latte');

INSERT INTO produk (nama, harga, deskripsi, gambar)
SELECT 'Matcha Milk', 20000, 'Perpaduan matcha dan susu.', 'images/matchamilk.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama='Matcha Milk');

INSERT INTO produk (nama, harga, deskripsi, gambar)
SELECT 'Strawberry Matcha', 25000, 'Perpaduan matcha dan strawberry.', 'images/strawberrymatcha.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama='Strawberry Matcha');

INSERT INTO produk (nama, harga, deskripsi, gambar)
SELECT 'Coconut Matcha', 20000, 'Matcha yang dipadukan dengan rasa kelapa.', 'images/coconutmatcha.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama='Coconut Matcha');

INSERT INTO produk (nama, harga, deskripsi, gambar)
SELECT 'Oreo Matcha', 22000, 'Matcha latte dengan remahan biskuit Oreo.', 'images/oreomatcha.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama='Oreo Matcha');

INSERT INTO produk (nama, harga, deskripsi, gambar)
SELECT 'Matcha Boba', 20000, 'Matcha latte dengan tambahan boba kenyal.', 'images/matchaboba.jpg'
WHERE NOT EXISTS (SELECT 1 FROM produk WHERE nama='Matcha Boba');
