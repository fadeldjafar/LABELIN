<?php
// config.php
// Pengaturan koneksi database dan aturan batas Labelin.
// Semua pengaturan ada di sini supaya mudah dipindah ke hosting (InfinityFree).

// --- Pengaturan database ---
// Di Laragon biasanya host "localhost", user "root", password kosong.
// Di InfinityFree: host seperti "sql123.infinityfree.com", user "if0_xxxx", password dari panel.
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'labelin');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- Aturan batas (dipakai untuk validasi dan nanti diuji Analisis Nilai Batas) ---
define('MIN_PRODUK', 1);          // jumlah produk minimal per pembuatan label
define('MAX_PRODUK', 20);         // jumlah produk maksimal per pembuatan label
define('MAX_NAMA_PRODUK', 30);    // panjang nama produk maksimal (karakter)

// --- Koneksi database dengan PDO ---
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // error database dilempar sebagai exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // hasil query berupa array asosiatif
    ]);
} catch (PDOException $e) {
    // Pesan sederhana, tanpa menampilkan detail password
    die('Koneksi database gagal. Pastikan MySQL sudah menyala dan database "labelin" sudah di-import. Detail: ' . $e->getMessage());
}
