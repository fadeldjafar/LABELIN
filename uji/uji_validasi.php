<?php
// uji/uji_validasi.php
// Uji Basis Path Testing untuk fungsi validasiProduk($nama, $harga, $satuan).
// Jalankan dari folder proyek: php uji/uji_validasi.php
// Logika yang diuji: functions.php SETELAH perbaikan cacat (V(G) = 8).

require __DIR__ . '/../functions.php';

// Konstanta dari config.php. Diuji terpisah supaya tidak perlu koneksi database.
if (!defined('MAX_NAMA_PRODUK')) {
    define('MAX_NAMA_PRODUK', 30);
}

/**
 * Menentukan cabang yang dilewati dari pesan error yang unik tiap cabang.
 */
function cabangDilewati($aktual)
{
    if ($aktual === 'Nama produk wajib diisi.') {
        return 'D1 benar (nama kosong) -> N3';
    }
    if (strpos($aktual, 'Nama produk maksimal') === 0) {
        return 'D2 benar (nama > ' . MAX_NAMA_PRODUK . ' karakter) -> N5';
    }
    if ($aktual === 'Harga harus berupa angka.') {
        return 'D3 benar (harga bukan angka) -> N7';
    }
    if ($aktual === 'Harga tidak boleh negatif.') {
        return 'D4 benar (harga negatif) -> N9';
    }
    if ($aktual === 'Harga harus berupa bilangan bulat.') {
        return 'D5 benar (harga bukan bilangan bulat) -> N11';
    }
    if (strpos($aktual, 'Harga terlalu besar') === 0) {
        return 'D6 benar (harga > 2147483647) -> N13';
    }
    if (strpos($aktual, 'Satuan wajib diisi') === 0) {
        return 'D7 benar (satuan kosong) -> N15';
    }
    if ($aktual === '') {
        return 'semua keputusan salah -> N16 (data valid)';
    }
    return 'tidak dikenali';
}

function tampilNilai($teks)
{
    return '"' . str_replace(["\r", "\n"], ['\r', '\n'], $teks) . '"';
}

function cetakKasus($judul, $daftar)
{
    $lulus = 0;
    $gagal = 0;

    echo $judul . PHP_EOL;
    echo str_repeat('=', strlen($judul)) . PHP_EOL;

    foreach ($daftar as $kasus) {
        $aktual = validasiProduk($kasus['nama'], $kasus['harga'], $kasus['satuan']);
        $ok     = ($aktual === $kasus['harapan']);
        if ($ok) {
            $lulus++;
        } else {
            $gagal++;
        }

        echo '[' . $kasus['id'] . '] Urutan simpul: ' . $kasus['jalur'] . PHP_EOL;
        echo '  Masukan    : nama=' . tampilNilai($kasus['nama'])
            . ', harga=' . tampilNilai($kasus['harga'])
            . ', satuan=' . tampilNilai($kasus['satuan']) . PHP_EOL;
        echo '  Diharapkan : ' . tampilNilai($kasus['harapan']) . PHP_EOL;
        echo '  Aktual     : ' . tampilNilai($aktual) . PHP_EOL;
        echo '  Cabang     : ' . cabangDilewati($aktual) . PHP_EOL;
        echo '  Status     : ' . ($ok ? 'LULUS' : 'GAGAL') . PHP_EOL . PHP_EOL;
    }

    echo 'Ringkasan ' . $judul . ': ' . count($daftar) . ' kasus, '
        . $lulus . ' LULUS, ' . $gagal . ' GAGAL' . PHP_EOL . PHP_EOL;

    return $gagal;
}

echo 'UJI BASIS PATH TESTING - validasiProduk($nama, $harga, $satuan)' . PHP_EOL;
echo 'Fungsi di: functions.php (setelah perbaikan cacat) | PHP ' . PHP_VERSION . ' | ' . date('Y-m-d H:i:s') . PHP_EOL;
echo 'CFG: N1..N17, sisi E = 23, simpul keputusan = 7 (N2, N4, N6, N8, N10, N12, N14), V(G) = 8' . PHP_EOL;
echo PHP_EOL;

$jalur = [
    [
        'id'      => 'P1',
        'jalur'   => 'N1 -> N2 -> N3 -> N17',
        'nama'    => '',
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => 'Nama produk wajib diisi.',
    ],
    [
        'id'      => 'P2',
        'jalur'   => 'N1 -> N2 -> N4 -> N5 -> N17',
        'nama'    => str_repeat('A', 31),
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => 'Nama produk maksimal 30 karakter (saat ini 31 karakter).',
    ],
    [
        'id'      => 'P3',
        'jalur'   => 'N1 -> N2 -> N4 -> N6 -> N7 -> N17',
        'nama'    => 'Kopi',
        'harga'   => '12abc',
        'satuan'  => 'pcs',
        'harapan' => 'Harga harus berupa angka.',
    ],
    [
        'id'      => 'P4',
        'jalur'   => 'N1 -> N2 -> N4 -> N6 -> N8 -> N9 -> N17',
        'nama'    => 'Kopi',
        'harga'   => '-5000',
        'satuan'  => 'pcs',
        'harapan' => 'Harga tidak boleh negatif.',
    ],
    [
        'id'      => 'P5',
        'jalur'   => 'N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N11 -> N17',
        'nama'    => 'Kopi',
        'harga'   => '1.5',
        'satuan'  => 'pcs',
        'harapan' => 'Harga harus berupa bilangan bulat.',
    ],
    [
        'id'      => 'P6',
        'jalur'   => 'N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N13 -> N17',
        'nama'    => 'Kopi',
        'harga'   => '99999999999999999999',
        'satuan'  => 'pcs',
        'harapan' => 'Harga terlalu besar (maksimal 2147483647).',
    ],
    [
        'id'      => 'P7',
        'jalur'   => 'N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N14 -> N15 -> N17',
        'nama'    => 'Kopi',
        'harga'   => '5000',
        'satuan'  => '',
        'harapan' => 'Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).',
    ],
    [
        'id'      => 'P8',
        'jalur'   => 'N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N14 -> N16 -> N17',
        'nama'    => 'Kopi',
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => '',
    ],
];

$kasusCacat = [
    [
        'id'      => 'C1',
        'jalur'   => 'cabang D1 (nama kosong)',
        'nama'    => '   ',
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => 'Nama produk wajib diisi.',
    ],
    [
        'id'      => 'C2',
        'jalur'   => 'cabang D3 (harga bukan angka)',
        'nama'    => 'Kopi',
        'harga'   => '12abc',
        'satuan'  => 'pcs',
        'harapan' => 'Harga harus berupa angka.',
    ],
    [
        'id'      => 'C3',
        'jalur'   => 'cabang D5 (harga bukan bilangan bulat)',
        'nama'    => 'Kopi',
        'harga'   => '1.5',
        'satuan'  => 'pcs',
        'harapan' => 'Harga harus berupa bilangan bulat.',
    ],
    [
        'id'      => 'C4',
        'jalur'   => 'cabang D5 (harga bukan bilangan bulat)',
        'nama'    => 'Kopi',
        'harga'   => '1e3',
        'satuan'  => 'pcs',
        'harapan' => 'Harga harus berupa bilangan bulat.',
    ],
    [
        'id'      => 'C5',
        'jalur'   => 'cabang D6 (harga melebihi batas kolom INT)',
        'nama'    => 'Kopi',
        'harga'   => '99999999999999999999',
        'satuan'  => 'pcs',
        'harapan' => 'Harga terlalu besar (maksimal 2147483647).',
    ],
    [
        'id'      => 'C5a',
        'jalur'   => 'batas tepat D6 (harga = 2147483647, valid)',
        'nama'    => 'Kopi',
        'harga'   => '2147483647',
        'satuan'  => 'pcs',
        'harapan' => '',
    ],
    [
        'id'      => 'C5b',
        'jalur'   => 'cabang D6 (harga = 2147483648)',
        'nama'    => 'Kopi',
        'harga'   => '2147483648',
        'satuan'  => 'pcs',
        'harapan' => 'Harga terlalu besar (maksimal 2147483647).',
    ],
    [
        'id'      => 'C6',
        'jalur'   => 'cabang D3 (harga kosong)',
        'nama'    => 'Kopi',
        'harga'   => '',
        'satuan'  => 'pcs',
        'harapan' => 'Harga harus berupa angka.',
    ],
    [
        'id'      => 'C7',
        'jalur'   => 'data valid (nama beraksen)',
        'nama'    => 'Kopi Café Spesial',
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => '',
    ],
    [
        'id'      => 'C7a',
        'jalur'   => 'data valid (nama 30 huruf beraksen)',
        'nama'    => str_repeat('é', 30),
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => '',
    ],
    [
        'id'      => 'C7b',
        'jalur'   => 'cabang D2 (nama 31 huruf beraksen)',
        'nama'    => str_repeat('é', 31),
        'harga'   => '5000',
        'satuan'  => 'pcs',
        'harapan' => 'Nama produk maksimal 30 karakter (saat ini 31 karakter).',
    ],
];

$gagal = 0;
$gagal += cetakKasus('A. UJI JALUR INDEPENDEN (V(G) = 8)', $jalur);
$gagal += cetakKasus('B. UJI ULANG KASUS CACAT DAN BATAS (langkah 7)', $kasusCacat);

echo 'TOTAL: ' . ($gagal === 0 ? 'semua kasus LULUS' : $gagal . ' kasus GAGAL') . PHP_EOL;

exit($gagal === 0 ? 0 : 1);
