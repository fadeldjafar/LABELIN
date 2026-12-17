<?php
// riwayat.php - daftar semua label yang pernah dibuat (fitur 2: Riwayat Label)
require 'config.php';
require 'functions.php';

// Ambil semua batch beserta jumlah produk tiap batch
$sql = 'SELECT b.id, b.nama_toko, b.dibuat_pada, COUNT(p.id) AS jumlah_produk
        FROM batch_label b
        LEFT JOIN produk_label p ON p.batch_id = b.id
        GROUP BY b.id, b.nama_toko, b.dibuat_pada
        ORDER BY b.dibuat_pada DESC, b.id DESC';
$daftarBatch = $pdo->query($sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Label - Labelin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 860px;">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
        <h1 class="h4 mb-1">Riwayat Label</h1>
        <a href="index.php" class="btn btn-primary btn-sm">Buat Label Baru</a>
    </div>
    <p class="text-muted mb-4">Semua label yang pernah dibuat dan tersimpan di database.</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($daftarBatch)): ?>
                <p class="text-muted mb-0">Belum ada riwayat label. <a href="index.php">Buat label baru</a>.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Toko</th>
                                <th>Jumlah Produk</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftarBatch as $batch): ?>
                                <tr>
                                    <td><?= htmlspecialchars($batch['nama_toko']) ?></td>
                                    <td><?= (int) $batch['jumlah_produk'] ?></td>
                                    <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($batch['dibuat_pada']))) ?></td>
                                    <td>
                                        <a href="hasil.php?id=<?= (int) $batch['id'] ?>" class="btn btn-outline-primary btn-sm">
                                            Lihat dan Cetak
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <p class="text-center text-muted small mt-3">Labelin &middot; tugas Implementasi dan Pengujian Perangkat Lunak</p>
</div>

</body>
</html>
