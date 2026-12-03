-- Database TokoRapuh. Berkas ini dijalankan sekali saat database pertama kali dibuat.
-- Untuk mengulang dari awal: docker compose down -v, lalu docker compose up -d

SET NAMES utf8mb4;

-- Akun database khusus untuk aplikasi (least privilege).
-- Akun ini hanya boleh membaca dan menulis data, tidak boleh menghapus tabel atau mengubah struktur.
CREATE USER 'toko_app'@'%' IDENTIFIED BY 'toko-app-2026';
GRANT SELECT, INSERT, UPDATE, DELETE ON tokorapuh.* TO 'toko_app'@'%';

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  deskripsi TEXT,
  harga INT NOT NULL
);

CREATE TABLE pengguna (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  peran VARCHAR(20) NOT NULL DEFAULT 'pembeli',
  foto VARCHAR(255) DEFAULT NULL,
  gagal_masuk INT NOT NULL DEFAULT 0,
  terkunci_sampai DATETIME DEFAULT NULL
);

CREATE TABLE ulasan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_produk INT NOT NULL,
  nama VARCHAR(100) NOT NULL,
  isi TEXT NOT NULL,
  dibuat DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pesanan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pengguna INT NOT NULL,
  total INT NOT NULL,
  dibuat DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produk (nama, deskripsi, harga) VALUES
('Kopi Susu Gula Aren', 'Kopi susu literan dengan gula aren asli.', 18000),
('Keripik Tempe Pedas', 'Keripik tempe renyah, pedasnya pas.', 12000),
('Kopi Jum''at Pagi', 'Biji kopi robusta sangrai sedang untuk pagi yang santai.', 20000),
('Sambal Bawang Botol', 'Sambal bawang rumahan dalam botol kaca.', 25000),
('Tas Anyaman Pandan', 'Tas jinjing dari anyaman daun pandan.', 85000),
('Kaos Hello World', 'Kaos katun bertuliskan Hello World.', 90000),
('Stiker Laptop Kode', 'Satu set stiker bertema pemrograman.', 15000),
('Batik Tulis Mega Mendung', 'Kain batik tulis motif mega mendung.', 250000);

-- Akun latihan. Perhatikan kolom password: sebagian tersimpan apa adanya, sebagian memakai MD5.
INSERT INTO pengguna (nama, email, password, peran) VALUES
('Admin Toko', 'admin@tokorapuh.test', 'admin123', 'admin'),
('Budi', 'budi@contoh.test', 'kucing123', 'pembeli'),
('Sinta', 'sinta@contoh.test', MD5('rahasia2024'), 'pembeli'),
('Dito', 'dito@contoh.test', MD5('123456'), 'pembeli'),
('Rina', 'rina@contoh.test', MD5('123456'), 'pembeli');

INSERT INTO ulasan (id_produk, nama, isi) VALUES
(1, 'Sinta', 'Manisnya pas, cocok untuk teman belajar.'),
(1, 'Dito', 'Pengiriman cepat, botolnya rapi.'),
(2, 'Budi', 'Pedasnya nendang!');
