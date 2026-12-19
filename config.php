<?php
// config.php
// Pengaturan koneksi database dan aturan batas Labelin.
// Semua pengaturan ada di sini supaya mudah dipindah ke hosting (InfinityFree).

// --- Pengaturan database ---
// Bawaan untuk Laragon: host "localhost", user "root", password kosong.
// Untuk hosting (InfinityFree): jangan menaruh password hosting di file ini,
// karena file ini ikut diunggah ke GitHub. Buat file config.local.php di folder
// yang sama (sudah tercantum di .gitignore) berisi:
//
//   <?php
//   define('DB_HOST', 'sqlXXX.infinityfree.com');
//   define('DB_PORT', '3306');
//   define('DB_NAME', 'if0_xxxxxxxx_labelin');
//   define('DB_USER', 'if0_xxxxxxxx');
//   define('DB_PASS', 'password-dari-panel');
//
// Kalau config.local.php ada, nilainya yang dipakai. Kalau tidak ada, dipakai
// nilai bawaan untuk Laragon di bawah ini.
if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
} else {
    define('DB_HOST', 'localhost');
    define('DB_PORT', '3306');
    define('DB_NAME', 'labelin');
    define('DB_USER', 'root');
    define('DB_PASS', '');
}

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
