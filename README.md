# Labelin

Labelin adalah aplikasi web sederhana untuk membuat label harga produk secara massal.
Pengguna memasukkan banyak produk sekaligus, lalu aplikasi langsung menampilkan
pratinjau label siap cetak.

## Masalah yang diselesaikan

Pemilik toko kecil dan pedagang biasanya membuat label harga secara manual, satu per satu.
Kalau produknya banyak (misalnya 20 barang), pekerjaan ini memakan waktu dan mudah salah.
Labelin membuat semuanya dalam satu kali input, lalu dicetak lewat browser.

## Pengguna dan kebutuhannya

- **Pengguna:** pemilik toko kecil, pedagang pasar, pemilik warung.
- **Kebutuhan:** membuat banyak label harga dengan cepat, praktis, dan mudah dicetak.

## Fitur utama

**Generator label harga otomatis dari banyak data produk yang dimasukkan sekaligus.**

Alur:
1. Buka aplikasi (tanpa login).
2. Isi nama toko.
3. Isi beberapa produk: nama produk, harga, dan satuan (pcs, kg, liter, bungkus, dll).
   Baris bisa ditambah dan dihapus.
4. Tekan **Buat Label**.
5. Data divalidasi lalu disimpan ke MySQL.
6. Pratinjau semua label muncul.
7. Tekan **Cetak Label** untuk mencetak lewat browser (kertas A4, 3 kolom).

Tidak ada fitur lain di luar generator label: tidak ada login, tidak ada inventaris,
tidak ada sistem penjualan.

## Teknologi

- PHP native (tanpa framework)
- MySQL dengan PDO dan prepared statement
- HTML + CSS
- Bootstrap 5 (CDN)
- JavaScript biasa (tanpa library tambahan)
- Cetak lewat browser (`window.print` dan `@media print`)

## Struktur file

```
labelin/
  index.php              formulir input
  proses.php             validasi, simpan data, redirect ke hasil
  hasil.php              pratinjau label + tombol cetak
  config.php             koneksi PDO + konstanta aturan batas
  functions.php          fungsi validasiProduk() dan formatRupiah()
  database.sql           database, tabel, dan data contoh
  assets/css/style.css   tampilan + aturan cetak
  assets/js/app.js       tambah/hapus baris + isi data contoh
  README.md
  .gitignore
```

## Aturan batas

Nilai batas ada di `config.php` dan diperiksa di server:

| Aturan | Konstanta | Nilai |
|---|---|---|
| Jumlah produk minimal | `MIN_PRODUK` | 1 |
| Jumlah produk maksimal | `MAX_PRODUK` | 20 |
| Panjang nama produk maksimal | `MAX_NAMA_PRODUK` | 30 karakter |

Jika aturan dilanggar, muncul pesan error yang jelas dan isian sebelumnya tetap ada
(tidak dihapus, tidak dipotong). Formulir tidak menggunakan `maxlength`, jadi input
tidak diubah diam-diam dan pengujian batas tetap akurat.

Dua keputusan kecil saat pengerjaan:

- Harga disimpan sebagai bilangan bulat rupiah (tanpa desimal), sesuai tipe `INT` di database.
- Baris yang ketiga kolomnya kosong diabaikan, karena biasanya hanya sisa baris tambahan.

## Cara menjalankan di Laragon (Windows)

1. Letakkan folder proyek di dalam `C:\laragon\www\labelin`.
2. Nyalakan **Apache** dan **MySQL** dari menu Laragon.
3. Import `database.sql`:
   - Buka HeidiSQL (atau phpMyAdmin), lalu jalankan seluruh isi file `database.sql`.
   - File ini membuat database `labelin`, tabel `batch_label` dan `produk_label`,
     serta satu data contoh.
4. Sesuaikan `config.php` bila perlu. Bawaan proyek:
   - host `localhost`, port `3306`, database `labelin`, user `root`, password kosong.
   - Kalau MySQL Laragon kamu memakai password, ubah `DB_PASS`.
5. Buka `http://localhost/labelin`.

### Pindah ke hosting (InfinityFree, untuk UAS)

Cukup ubah bagian atas `config.php`:

```php
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_NAME', 'if0_xxxxxxxx_labelin');
define('DB_USER', 'if0_xxxxxxxx');
define('DB_PASS', 'password-dari-panel');
```

Lalu import `database.sql` lewat phpMyAdmin hosting. Tidak ada file lain yang perlu diubah.

## Cara mencoba fitur utama tanpa login

1. Buka `http://localhost/labelin`.
2. Tekan tombol **Isi Data Contoh** (nama toko dan 6 produk terisi otomatis).
3. Tekan **Buat Label**.
4. Pratinjau 6 label muncul, beserta nama toko dan jumlah label.
5. Tekan **Cetak Label** untuk melihat tampilan cetak.

## Pengujian manual singkat

1. Buka formulir, kosongkan semua, tekan **Buat Label** → muncul error "Nama toko wajib diisi"
   dan "Minimal 1 produk harus diisi", isian tidak hilang.
2. Isi nama toko + 1 produk lengkap → label berhasil dibuat.
3. Isi 20 produk → berhasil. Isi 21 produk → error "Maksimal 20 produk...".
4. Nama produk tepat 30 karakter → berhasil. 31 karakter → error panjang nama.
5. Harga diisi `abc` → error "Harga harus berupa angka".
6. Harga diisi `-5000` → error "Harga tidak boleh negatif".
7. Satuan dikosongkan → error "Satuan wajib diisi".
8. Hapus semua baris sampai tersisa 1 → tombol hapus otomatis nonaktif.
9. Cetak: Ctrl+P, pilih A4, pastikan tombol dan teks petunjuk tidak ikut tercetak,
   label tersusun 3 kolom dengan garis putus-putus.

## Bukti fitur berjalan

Tiga tangkapan layar di bawah diambil dari aplikasi yang benar-benar dijalankan
(Chrome headless) memakai data contoh dari `database.sql`.

![Formulir input](screenshots/1-formulir.png)
![Pratinjau label](screenshots/2-pratinjau.png)
![Pratinjau tampilan cetak](screenshots/3-pratinjau-cetak.png)

Tambahkan juga tangkapan layar isi tabel `batch_label` dan `produk_label` di HeidiSQL
sebagai bukti data benar-benar tersimpan ke MySQL (misalnya file `screenshots/4-database.png`).

## Status pengujian

Yang sudah diuji saat pengembangan:

- `php -l` untuk semua file PHP: tidak ada error sintaks.
- Import `database.sql`: database dan tabel terbentuk, data contoh tersimpan.
- Kirim data lewat formulir: data masuk ke `batch_label` dan `produk_label`, label tampil.
- Validasi batas: 20 produk berhasil, 21 produk ditolak; nama 30 karakter berhasil,
  31 karakter ditolak; isian tidak hilang dan tidak dipotong saat error.
- Validasi produk: nama kosong, harga bukan angka, harga negatif, satuan kosong ditolak.
- Output aman: nama toko/produk berisi tag HTML tampil sebagai teks biasa.
- Tampilan cetak diukur di Chrome (media print): 3 kolom, garis putus-putus hitam,
  tombol dan petunjuk tidak ikut tercetak, A4 satu halaman untuk 20 label.

Belum diuji: pencetakan ke printer sungguhan dan tampilan di HP fisik.

## Catatan penggunaan AI

Proyek ini dibuat dengan bantuan AI (Freebuff). Salinan sesi chat dilampirkan
di file `chat-freebuff.md` pada repositori ini sebagai bukti penggunaan AI.

## Catatan pribadi

Data contoh pada `database.sql` memakai toko fiktif "Toko Sembako Bu Ani".
Tidak ada password, token, atau data pribadi asli di dalam repositori ini.
