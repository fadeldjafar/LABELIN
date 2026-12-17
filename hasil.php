<?php
// hasil.php - pratinjau semua label dan tombol cetak
require 'config.php';
require 'functions.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Ambil data toko (batch)
$stmt = $pdo->prepare('SELECT id, nama_toko, dibuat_pada FROM batch_label WHERE id = ?');
$stmt->execute([$id]);
$batch = $stmt->fetch();

// Ambil semua produk milik batch tersebut
$daftarProduk = [];
if ($batch) {
    $stmt = $pdo->prepare('SELECT nama_produk, harga, satuan FROM produk_label WHERE batch_id = ? ORDER BY id');
    $stmt->execute([$id]);
    $daftarProduk = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Label - Labelin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 900px;">

    <?php if (!$batch): ?>
        <div class="alert alert-warning">
            Data label tidak ditemukan. <a href="index.php">Kembali ke formulir</a>.
        </div>
    <?php else: ?>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
            <div>
                <h1 class="h4 mb-1">Pratinjau Label</h1>
                <p class="text-muted mb-0">
                    Toko: <strong><?= htmlspecialchars($batch['nama_toko']) ?></strong>
                    &middot; Jumlah label: <strong><?= count($daftarProduk) ?></strong>
                    &middot; Dibuat: <?= htmlspecialchars(date('d/m/Y H:i', strtotime($batch['dibuat_pada']))) ?>
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <label for="pilih-kolom" class="form-label mb-0 small">Jumlah kolom cetak</label>
                <select id="pilih-kolom" class="form-select form-select-sm" style="width: auto;">
                    <option value="2">2 kolom</option>
                    <option value="3" selected>3 kolom</option>
                    <option value="4">4 kolom</option>
                </select>
                <a href="riwayat.php" class="btn btn-outline-secondary">Riwayat</a>
                <a href="index.php" class="btn btn-outline-secondary">Buat Label Baru</a>
                <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Label</button>
            </div>
        </div>

        <!-- Judul untuk versi cetak -->
        <div class="cetak-judul">
            <?= htmlspecialchars($batch['nama_toko']) ?> &middot; <?= count($daftarProduk) ?> label
        </div>

        <!-- Grid label: 3 kolom -->
        <div class="label-grid">
            <?php foreach ($daftarProduk as $produk): ?>
                <div class="label-card">
                    <div class="label-toko"><?= htmlspecialchars($batch['nama_toko']) ?></div>
                    <div class="label-nama"><?= htmlspecialchars($produk['nama_produk']) ?></div>
                    <div class="label-harga"><?= htmlspecialchars(formatRupiah($produk['harga'])) ?></div>
                    <div class="label-satuan">per <?= htmlspecialchars($produk['satuan']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="text-muted small mt-4 no-print">
            Tips: pada dialog cetak, matikan "Headers and footers" dan pilih ukuran kertas A4.
            Garis putus-putus pada label adalah panduan potong.
        </p>

        <script src="assets/js/app.js"></script>
    <?php endif; ?>
</div>

</body>
</html>
