<?php
// functions.php
// Kumpulan fungsi bantu: validasi produk dan format rupiah.

/**
 * Memvalidasi satu produk.
 *
 * Mengembalikan pesan error (string), atau string kosong '' jika data valid.
 * Urutan pemeriksaan dibuat sederhana (if / else if) supaya mudah digambar
 * sebagai grafik alur kontrol untuk Basis Path Testing di UAS.
 */
function validasiProduk($nama, $harga, $satuan)
{
    $nama   = trim($nama);
    $harga  = trim($harga);
    $satuan = trim($satuan);

    if ($nama === '') {
        // (1) nama kosong
        return 'Nama produk wajib diisi.';
    } else if (mb_strlen($nama) > MAX_NAMA_PRODUK) {
        // (2) nama terlalu panjang
        return 'Nama produk maksimal ' . MAX_NAMA_PRODUK . ' karakter (saat ini ' . mb_strlen($nama) . ' karakter).';
    } else if (!is_numeric($harga)) {
        // (3) harga bukan angka (termasuk harga kosong)
        return 'Harga harus berupa angka.';
    } else if ((float) $harga < 0) {
        // (4) harga negatif
        return 'Harga tidak boleh negatif.';
    } else if ($satuan === '') {
        // (5) satuan kosong
        return 'Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).';
    }

    // Semua pemeriksaan lolos
    return '';
}

/**
 * Mengubah angka menjadi format rupiah, contoh: 15000 -> "Rp 15.000".
 */
function formatRupiah($angka)
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}
