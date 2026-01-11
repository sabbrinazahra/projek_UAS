CREATE DATABASE IF NOT EXISTS katalog_fashion;
USE katalog_fashion;

CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_produk VARCHAR(255) NOT NULL,
    deskripsi TEXT,
    harga INT NOT NULL,
    kategori VARCHAR(100),
    gambar VARCHAR(255),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
