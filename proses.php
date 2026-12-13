<?php
// proses.php
// Tugas: validasi data formulir, simpan ke MySQL dalam satu transaksi,
// lalu pindah (redirect) ke hasil.php.

session_start();
require 'config.php';
require 'functions.php';

// Halaman ini hanya boleh dibuka lewat POST dari formulir
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// --- 1. Ambil data kiriman formulir ---
$namaToko = isset($_POST['nama_toko']) ? trim($_POST['nama_toko']) : '';

// Pastikan yang dikirim berupa array (bukan teks aneh)
$inputNama   = (isset($_POST['nama_produk']) && is_array($_POST['nama_produk'])) ? $_POST['nama_produk'] : [];
$inputHarga  = (isset($_POST['harga']) && is_array($_POST['harga'])) ? $_POST['harga'] : [];
$inputSatuan = (isset($_POST['satuan']) && is_array($_POST['satuan'])) ? $_POST['satuan'] : [];

$jumlahBaris = max(count($inputNama), count($inputHarga), count($inputSatuan));

// --- 2. Validasi ---
$errors     = [];
$barisForm  = [];  // semua baris, untuk ditampilkan lagi jika ada error
$produkValid = []; // hanya baris yang berisi data

if ($namaToko === '') {
    $errors[] = 'Nama toko wajib diisi.';
}

for ($i = 0; $i < $jumlahBaris; $i++) {
    $nama   = isset($inputNama[$i]) ? trim($inputNama[$i]) : '';
    $harga  = isset($inputHarga[$i]) ? trim($inputHarga[$i]) : '';
    $satuan = isset($inputSatuan[$i]) ? trim($inputSatuan[$i]) : '';

    // Simpan apa adanya (sudah di-trim) agar isian tidak hilang saat error
    $barisForm[] = ['nama' => $nama, 'harga' => $harga, 'satuan' => $satuan];

    // Baris yang ketiga kolomnya kosong diabaikan (biasanya sisa baris tambahan)
    if ($nama === '' && $harga === '' && $satuan === '') {
        continue;
    }

    // Validasi tiap produk memakai fungsi dari functions.php
    $pesan = validasiProduk($nama, $harga, $satuan);
    if ($pesan !== '') {
        $errors[] = 'Baris ' . ($i + 1) . ': ' . $pesan;
    }

    $produkValid[] = ['nama' => $nama, 'harga' => $harga, 'satuan' => $satuan];
}

// Aturan batas jumlah produk
$jumlahProduk = count($produkValid);
if ($jumlahProduk < MIN_PRODUK) {
    $errors[] = 'Minimal ' . MIN_PRODUK . ' produk harus diisi.';
} else if ($jumlahProduk > MAX_PRODUK) {
    $errors[] = 'Maksimal ' . MAX_PRODUK . ' produk per pembuatan label. Saat ini ada ' . $jumlahProduk . ' produk.';
}

// --- 3. Jika ada error: kembali ke formulir tanpa menghapus isian ---
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    $_SESSION['lama']   = ['nama_toko' => $namaToko, 'baris' => $barisForm];
    header('Location: index.php');
    exit;
}

// --- 4. Simpan ke database dalam satu transaksi ---
try {
    $pdo->beginTransaction();

    // Simpan data toko (batch)
    $stmt = $pdo->prepare('INSERT INTO batch_label (nama_toko, dibuat_pada) VALUES (?, NOW())');
    $stmt->execute([$namaToko]);
    $batchId = (int) $pdo->lastInsertId();

    // Simpan semua produk milik batch tersebut
    $stmt = $pdo->prepare('INSERT INTO produk_label (batch_id, nama_produk, harga, satuan) VALUES (?, ?, ?, ?)');
    foreach ($produkValid as $produk) {
        $stmt->execute([$batchId, $produk['nama'], (int) $produk['harga'], $produk['satuan']]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    // Batalkan semua perubahan kalau ada yang gagal
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['errors'] = ['Gagal menyimpan ke database: ' . $e->getMessage()];
    $_SESSION['lama']   = ['nama_toko' => $namaToko, 'baris' => $barisForm];
    header('Location: index.php');
    exit;
}

// --- 5. Tampilkan hasil ---
header('Location: hasil.php?id=' . $batchId);
exit;
