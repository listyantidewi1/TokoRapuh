<?php
// Menghubungkan aplikasi ke database MySQL.
// Data koneksi diambil dari docker-compose.yml.
$db = new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
    getenv('DB_USER'),
    getenv('DB_PASS')
);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

session_start();

function rupiah($angka) {
    return 'Rp' . number_format($angka, 0, ',', '.');
}
