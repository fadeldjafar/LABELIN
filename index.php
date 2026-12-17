<?php
// index.php - halaman formulir input label harga
session_start();
require 'config.php';
require 'functions.php';

// Ambil pesan error dan data lama dari session (dikirim oleh proses.php)
// Session dipakai supaya isian pengguna tidak hilang saat validasi gagal.
$errors   = $_SESSION['errors'] ?? [];
$lama     = $_SESSION['lama'] ?? null;
unset($_SESSION['errors'], $_SESSION['lama']);

$namaToko = $lama['nama_toko'] ?? '';

// Jika ada data lama, tampilkan lagi. Kalau tidak, mulai dengan 3 baris kosong.
$baris = $lama['baris'] ?? [
    ['nama' => '', 'harga' => '', 'satuan' => ''],
    ['nama' => '', 'harga' => '', 'satuan' => ''],
    ['nama' => '', 'harga' => '', 'satuan' => ''],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Labelin - Pembuat Label Harga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 860px;">

    <div class="d-flex justify-content-between align-items-center mb-1">
        <h1 class="h4 mb-1">Labelin</h1>
        <a href="riwayat.php" class="btn btn-outline-secondary btn-sm">Riwayat</a>
    </div>
    <p class="text-muted mb-4">Masukkan banyak produk sekaligus, lalu cetak label harganya.</p>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>Data belum bisa diproses:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($errors as $pesan): ?>
                    <li><?= htmlspecialchars($pesan) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="proses.php" method="post" id="form-label">

                <!-- Nama toko -->
                <div class="mb-3">
                    <label for="nama_toko" class="form-label">Nama Toko</label>
                    <input type="text" class="form-control" id="nama_toko" name="nama_toko"
                           value="<?= htmlspecialchars($namaToko) ?>" placeholder="Contoh: Toko Sembako Bu Ani">
                </div>

                <!-- Daftar produk -->
                <div class="table-responsive">
                    <table class="table align-middle mb-2">
                        <thead>
                            <tr>
                                <th style="width: 38%;">Nama Produk</th>
                                <th style="width: 25%;">Harga (Rp)</th>
                                <th style="width: 25%;">Satuan</th>
                                <th style="width: 12%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="daftar-produk" data-maks="<?= MAX_PRODUK ?>">
                            <?php foreach ($baris as $satu): ?>
                                <tr>
                                    <td>
                                        <input type="text" class="form-control" name="nama_produk[]"
                                               value="<?= htmlspecialchars($satu['nama']) ?>"
                                               placeholder="Nama produk">
                                    </td>
                                    <td>
                                        <input type="text" inputmode="numeric" class="form-control" name="harga[]"
                                               value="<?= htmlspecialchars($satu['harga']) ?>"
                                               placeholder="15000">
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" name="satuan[]"
                                               value="<?= htmlspecialchars($satu['satuan']) ?>"
                                               placeholder="pcs">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-danger btn-sm hapus-baris">Hapus</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="tambah-baris">+ Tambah Baris</button>
                    <label for="jumlah-contoh" class="form-label mb-0 small text-muted ms-1">Jumlah baris contoh</label>
                    <input type="number" class="form-control form-control-sm" id="jumlah-contoh"
                           value="6" min="1" style="width: 80px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="isi-contoh">Isi Data Contoh</button>
                    <span class="text-muted small ms-auto" id="info-jumlah"></span>
                </div>

                <p class="text-muted small mb-3">
                    Jumlah produk: minimal <?= MIN_PRODUK ?>, maksimal <?= MAX_PRODUK ?>.
                    Nama produk maksimal <?= MAX_NAMA_PRODUK ?> karakter.
                </p>

                <button type="submit" class="btn btn-primary w-100">Buat Label</button>
            </form>
        </div>
    </div>

    <p class="text-center text-muted small mt-3">Labelin &middot; tugas Implementasi dan Pengujian Perangkat Lunak</p>
</div>

<script src="assets/js/app.js"></script>
</body>
</html>
