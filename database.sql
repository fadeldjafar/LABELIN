-- database.sql
-- Cara pakai: import file ini lewat HeidiSQL / phpMyAdmin di Laragon.
-- File ini membuat database "labelin", dua tabel, dan satu data contoh.

CREATE DATABASE IF NOT EXISTS labelin
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE labelin;

-- Hapus tabel lama supaya file ini bisa di-import ulang dengan bersih
DROP TABLE IF EXISTS produk_label;
DROP TABLE IF EXISTS batch_label;

-- Tabel induk: satu baris = satu kali pembuatan label
CREATE TABLE batch_label (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_toko VARCHAR(100) NOT NULL,
  dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel anak: satu baris = satu label produk
CREATE TABLE produk_label (
  id INT AUTO_INCREMENT PRIMARY KEY,
  batch_id INT NOT NULL,
  nama_produk VARCHAR(30) NOT NULL,
  harga INT NOT NULL,
  satuan VARCHAR(20) NOT NULL,
  CONSTRAINT fk_produk_batch FOREIGN KEY (batch_id)
    REFERENCES batch_label(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- --- Data contoh ---
INSERT INTO batch_label (nama_toko, dibuat_pada) VALUES ('Toko Sembako Bu Ani', NOW());

INSERT INTO produk_label (batch_id, nama_produk, harga, satuan) VALUES
(1, 'Beras Premium 5 kg', 68000, 'karung'),
(1, 'Minyak Goreng 2 L', 32000, 'pouch'),
(1, 'Gula Pasir 1 kg', 17000, 'bungkus'),
(1, 'Telur Ayam', 28000, 'kg'),
(1, 'Kecap Manis 520 ml', 21000, 'botol'),
(1, 'Sabun Cuci 800 g', 14500, 'pcs');
