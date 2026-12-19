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

## Fitur

Aplikasi ini punya tiga fitur utama, semuanya bisa dipakai tanpa login.

### Fitur 1: Generator label harga otomatis

**Membuat label harga dari banyak data produk yang dimasukkan sekaligus.**

Alur:
1. Buka aplikasi (tanpa login).
2. Isi nama toko.
3. Isi beberapa produk: nama produk, harga, dan satuan (pcs, kg, liter, bungkus, dll).
   Baris bisa ditambah dan dihapus.
4. Tekan **Buat Label**.
5. Data divalidasi lalu disimpan ke MySQL.
6. Pratinjau semua label muncul.
7. Tekan **Cetak Label** untuk mencetak lewat browser.

### Fitur 2: Riwayat Label (`riwayat.php`)

**Melihat kembali label yang sudah pernah dibuat, lalu mencetaknya lagi.**

- Halaman `riwayat.php` menampilkan tabel semua batch yang tersimpan:
  nama toko, jumlah produk, dan tanggal dibuat.
- Setiap baris punya tombol **Lihat dan Cetak** yang membuka `hasil.php?id=...`
  dengan label yang sama seperti saat pertama dibuat.
- Tautan **Riwayat** ada di halaman utama (`index.php`) dan di halaman hasil (`hasil.php`).
- Halaman riwayat punya tombol **Buat Label Baru** untuk kembali ke formulir.

### Fitur 3: Pilih Jumlah Kolom Cetak (di `hasil.php`)

**Mengatur berapa kolom label pada pratinjau dan hasil cetak.**

- Ada pilihan **Jumlah kolom cetak**: 2, 3, atau 4 kolom. Bawaannya 3 kolom.
- Saat pilihan diubah, susunan label di pratinjau langsung berubah dan ikut terbawa
  ke hasil cetak. Semua diatur dengan JavaScript dan CSS.
- Pilihan kolom tidak disimpan ke database.
- `@media print` tetap rapi: kertas A4, garis putus-putus sebagai panduan potong,
  `page-break-inside: avoid` supaya label tidak terpotong di pergantian halaman.

Tidak ada fitur lain di luar ketiga fitur ini: tidak ada login, tidak ada inventaris,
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
  hasil.php              pratinjau label + pilihan kolom + tombol cetak
  riwayat.php            tabel semua label yang pernah dibuat (fitur 2)
  config.php             pengaturan database (baca config.local.php bila ada) + konstanta aturan batas
  config.local.php       (opsional, tidak ikut GitHub) kredensial hosting
  functions.php          fungsi validasiProduk() dan formatRupiah()
  database.sql           database, tabel, dan data contoh (untuk lokal/Laragon)
  database-hosting.sql   tabel dan data contoh saja (untuk phpMyAdmin InfinityFree)
  uji/uji_validasi.php   uji Basis Path Testing untuk validasiProduk()
  bukti/                 log hasil uji white-box (sebelum dan sesudah perbaikan)
  data-laporan-uas.md    laporan White-Box Testing (CFG, V(G), jalur, cacat)
  assets/css/style.css   tampilan + aturan cetak
  assets/js/app.js       tambah/hapus baris, isi data contoh, pilih kolom
  screenshots/           bukti tampilan dan log pengujian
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
(tidak dihapus, tidak dipotong). Server menolak data yang tidak valid, dan saat ditolak
tidak ada satu baris pun yang tersimpan ke database.

Hal-hal yang sengaja dibuat begitu supaya pengujian batas akurat:

- Input tidak memakai `maxlength`, jadi teks tidak dipotong diam-diam.
- Tombol **Tambah Baris** dan **Isi Data Contoh** tidak dibatasi 20 di JavaScript.
  Pengguna boleh membuat 21 baris atau lebih; server yang menolak dengan pesan error.
- Saat 21 produk dikirim, pesan yang muncul persis:
  `Maksimal 20 produk per pembuatan label. Saat ini ada 21 produk.`

Dua keputusan kecil saat pengerjaan:

- Harga wajib bilangan bulat rupiah (tanpa desimal atau notasi ilmiah), sesuai tipe `INT` di database.
  Nilai yang diterima: `0` sampai `2147483647` (batas kolom `INT`).
- Baris yang ketiga kolomnya kosong diabaikan, karena biasanya hanya sisa baris tambahan.

## Alat bantu pengujian: Isi Data Contoh

Di formulir ada kolom **Jumlah baris contoh** (angka bebas, default 6) dan tombol
**Isi Data Contoh**. Tombol ini membuat sebanyak itu baris dengan:

- nama toko: `Toko Uji`
- nama produk: `Produk 1`, `Produk 2`, dan seterusnya
- harga: `5000`
- satuan: `pcs`

Dengan begitu pengujian batas 19, 20, dan 21 produk cukup mengetik angka lalu menekan
**Isi Data Contoh** dan **Buat Label**. Kalau kolom jumlah dikosongkan, dipakai 6.
Kalau diisi angka kurang dari 1, dipakai 1.

## Cara menjalankan di Laragon (Windows)

1. Letakkan folder proyek di dalam `C:\laragon\www\labelin` (atau `D:\laragon\www\LABELIN`).
2. Nyalakan **Apache** dan **MySQL** dari menu Laragon.
3. Import `database.sql` lewat HeidiSQL atau phpMyAdmin. File ini membuat database
   `labelin`, tabel `batch_label` dan `produk_label`, serta satu data contoh.
   Perhatian: import ulang akan menghapus data lama di dua tabel itu.
4. Sesuaikan `config.php` bila perlu. Bawaan proyek:
   - host `localhost`, port `3306`, database `labelin`, user `root`, password kosong.
5. Buka `http://localhost/labelin` (atau `http://LABELIN.test` mengikuti pengaturan Laragon).

## Deploy ke InfinityFree

Langkah singkat agar aplikasi bisa dibuka di InfinityFree:

1. Buat hosting dan database MySQL di panel InfinityFree. Catat host (misalnya
   `sqlXXX.infinityfree.com`), nama database (misalnya `if0_xxxxxxxx_labelin`),
   user, dan password dari panel.
2. Unggah semua file proyek ke folder `htdocs` lewat File Manager atau FTP.
   Jangan unggah folder `.git`, `screenshots`, atau `bukti` bila tidak perlu.
3. Buka **phpMyAdmin** dari panel InfinityFree, pilih database yang tadi dibuat,
   lalu import `database-hosting.sql`. File ini tidak berisi `CREATE DATABASE` dan
   `USE`, karena database di InfinityFree dibuat lewat panel dengan nama bawaan.
4. Buat file `config.local.php` di folder yang sama dengan `config.php` (lewat
   File Manager). Isinya:

   ```php
   <?php
   define('DB_HOST', 'sqlXXX.infinityfree.com');
   define('DB_PORT', '3306');
   define('DB_NAME', 'if0_xxxxxxxx_labelin');
   define('DB_USER', 'if0_xxxxxxxx');
   define('DB_PASS', 'password-dari-panel');
   ```

   `config.php` otomatis memakai isi `config.local.php` bila file itu ada.
   `config.local.php` sudah tercantum di `.gitignore`, jadi password hosting tidak
   ikut terunggah ke GitHub. Jangan pernah menaruh password hosting di `config.php`
   yang di-commit.
5. Buka alamat situs InfinityFree, lalu coba buat label dan buka halaman riwayat.

Kode memakai PHP 7.4 atau lebih baru (tanpa sintaks khusus PHP 8). Ekstensi yang
perlu aktif: `pdo_mysql` dan `mbstring` (bawaan InfinityFree).

## Cara mencoba fitur tanpa login

### Fitur 1 (generator label)
1. Buka halaman utama.
2. Biarkan **Jumlah baris contoh** di angka 6, tekan **Isi Data Contoh**.
3. Tekan **Buat Label**.
4. Pratinjau 6 label muncul, beserta nama toko dan jumlah label.

### Fitur 2 (riwayat)
1. Klik **Riwayat** di kanan atas halaman utama.
2. Tabel menampilkan semua batch: nama toko, jumlah produk, tanggal dibuat.
3. Klik **Lihat dan Cetak** pada salah satu baris → muncul label yang sama.

### Fitur 3 (jumlah kolom cetak)
1. Di halaman hasil, ubah **Jumlah kolom cetak** ke 2, 3, atau 4.
2. Susunan label di pratinjau langsung berubah.
3. Tekan **Cetak Label** (Ctrl+P), pilih kertas A4, dan lihat pratinjau cetak.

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
9. Riwayat: klik **Lihat dan Cetak** → label sama muncul lagi.
10. Pilih 2, 3, 4 kolom → pratinjau dan hasil cetak mengikuti; Ctrl+P tetap rapi.

## Hasil Uji Analisis Nilai Batas (UTS)

Aturan yang diuji: `MAX_PRODUK = 20` di `config.php`.
Data uji sama untuk ketiganya: nama toko `Toko Uji`, produk `Produk 1` s.d. `Produk N`,
harga `5000`, satuan `pcs`. Hanya jumlah produk yang berbeda.

| Nilai batas | Data uji | Hasil aktual | Tersimpan di database? |
|---|---|---|---|
| Di bawah batas (19) | 19 produk | Berhasil, diarahkan ke `hasil.php?id=2`, 19 label tampil | Ya: batch id 2, 19 produk |
| Tepat di batas (20) | 20 produk | Berhasil, diarahkan ke `hasil.php?id=3`, 20 label tampil | Ya: batch id 3, 20 produk |
| Di atas batas (21) | 21 produk | Ditolak server, kembali ke `index.php` dengan pesan error | Tidak: jumlah batch tetap 3 |

Pesan error yang muncul untuk 21 produk (persis):

```
Maksimal 20 produk per pembuatan label. Saat ini ada 21 produk.
```

Saat 21 produk ditolak: 21 baris isian masih ada di formulir, baris `Produk 21` tidak
hilang, nama toko `Toko Uji` tetap terisi, dan pesan "melebihi batas maksimal 20" tampil
di penghitung baris.

Log lengkap: `screenshots/uts-log-uji.txt` (uji lewat HTTP/form yang sama) dan
`screenshots/uts-log-browser.txt` (uji antarmuka dengan Chrome headless).

## Bukti fitur berjalan

Tangkapan layar diambil dari aplikasi yang benar-benar dijalankan (Chrome headless).

![Formulir input](screenshots/1-formulir.png)
![Pratinjau label](screenshots/2-pratinjau.png)
![Pratinjau tampilan cetak](screenshots/3-pratinjau-cetak.png)

Bukti UTS:

![Halaman riwayat](screenshots/4-riwayat.png)
![Pratinjau 2 kolom](screenshots/5-pratinjau-2-kolom.png)
![Pratinjau 4 kolom](screenshots/6-pratinjau-4-kolom.png)
![Isi Data Contoh 21 baris](screenshots/7-isi-contoh-21-baris.png)
![Error 21 baris, isian tetap ada](screenshots/8-error-21-baris.png)
![Tampilan cetak 4 kolom](screenshots/9-cetak-4-kolom.png)

Tambahkan juga tangkapan layar isi tabel `batch_label` dan `produk_label` di HeidiSQL
sebagai bukti data tersimpan di MySQL (misalnya `screenshots/10-database.png`).

## Pengujian White-Box (UAS)

Fungsi yang diuji: `validasiProduk($nama, $harga, $satuan)` di `functions.php`.
Pengujian memakai Basis Path Testing (Control Flow Graph, kompleksitas siklomatik,
dan jalur independen). Laporan lengkap ada di `data-laporan-uas.md`.

Cara menjalankan uji jalur dari folder proyek:

```bash
php uji/uji_validasi.php
```

Skrip ini tidak membutuhkan database atau browser. Skrip memanggil `validasiProduk()`
untuk setiap jalur, lalu mencetak ID jalur, urutan simpul, masukan, hasil yang
diharapkan, hasil aktual, cabang yang dilewati (dilihat dari pesan error yang unik
tiap cabang), dan status `LULUS` atau `GAGAL`. Skrip keluar dengan kode 0 bila semua
kasus lulus.

Bukti uji yang tersimpan:

- `bukti/log-uas-sebelum.txt`: hasil `php uji/uji_validasi.php` sebelum perbaikan
  (6 jalur independen, V(G) = 6; 3 kasus cacat GAGAL).
- `bukti/log-uas-sesudah.txt`: hasil setelah perbaikan (8 jalur independen, V(G) = 8;
  semua kasus LULUS).
- `bukti/log-uas-form-sebelum.txt` dan `bukti/log-uas-form-sesudah.txt`: uji lewat
  formulir sungguhan (POST ke `proses.php`, redirect, pesan error, isi database).

Cacat yang ditemukan dan diperbaiki di `functions.php`:

1. Harga desimal (`1.5`) dan notasi ilmiah (`1e3`) diterima, lalu dipotong oleh
   `(int)` saat disimpan (`1.5` menjadi Rp 1). Perbaikannya: harga wajib hanya angka
   0-9, dengan pesan `Harga harus berupa bilangan bulat.`
2. Harga sangat besar (`99999999999999999999`) lolos validasi lalu gagal disimpan
   dengan pesan error SQL. Perbaikannya: harga di atas batas kolom `INT` ditolak
   dengan pesan `Harga terlalu besar (maksimal 2147483647).`

Perbaikan ini tidak menambah fitur baru. Harga `12abc`, `-5000`, harga kosong, nama
kosong, nama lebih dari 30 karakter, satuan kosong, dan nama beraksen tetap berjalan
seperti sebelumnya.

## Status pengujian

Sudah diuji dan berhasil:

- `php -l` untuk semua file PHP (termasuk `riwayat.php`): tidak ada error sintaks.
- Import `database.sql`: database dan tabel terbentuk, data contoh tersimpan.
- Fitur 1: kirim data lewat formulir → data masuk ke `batch_label` dan `produk_label`,
  label tampil; harga tampil sebagai `Rp 15.000`.
- Batas jumlah produk: 19 dan 20 berhasil tersimpan; 21 ditolak, tidak ada data tersimpan.
- Batas panjang nama: 30 karakter berhasil, 31 karakter ditolak; isian tidak hilang.
- Validasi produk: nama kosong, harga bukan angka, harga negatif, satuan kosong ditolak.
- Output aman: nama toko/produk berisi tag HTML tampil sebagai teks biasa.
- Isi Data Contoh: default 6 baris, bisa diisi 21; nama `Produk 1..21`, harga 5000,
  satuan pcs, toko `Toko Uji`.
- Fitur 2: riwayat menampilkan nama toko, jumlah produk, tanggal, tombol
  Lihat dan Cetak yang membuka `hasil.php?id=...` dengan jumlah label sama.
- Fitur 3: pilihan 2, 3, 4 kolom mengubah grid di layar dan di media cetak;
  tombol dan petunjuk tidak ikut tercetak; `page-break-inside: avoid` aktif.
- White-box (UAS): sebelum perbaikan, 6 jalur independen lulus; 3 kasus cacat gagal
  (`1.5`, `1e3`, harga sangat besar). Setelah perbaikan, 8 jalur independen lulus
  dan semua kasus cacat/batas lulus (lihat `bukti/log-uas-*.txt`).
- Formulir sungguhan (POST `proses.php`) diuji untuk semua jalur dan kasus cacat;
  data tidak valid tidak menambah baris di database.
- `config.php` membaca `config.local.php` bila ada (diuji lokal dengan file sementara).

Belum diuji: pencetakan ke printer sungguhan, dialog cetak browser secara visual,
tampilan di HP fisik, aplikasi yang berjalan langsung di hosting InfinityFree,
dan eksekusi di PHP 7.4 asli (yang tersedia hanya PHP 8.3; sintaks sudah diperiksa
agar kompatibel dengan PHP 7.4).

## Menyimpan perubahan ke GitHub

Repo sudah terhubung ke `https://github.com/fadeldjafar/LABELIN.git` dengan nama remote `origin`.
Jalankan dari folder proyek:

```bash
git status                    # lihat file yang berubah
git add .                     # masukkan semua perubahan ke antrean commit
git commit -m "UAS: white-box testing validasiProduk, perbaikan cacat harga, dan persiapan deploy InfinityFree"
git push origin main          # unggah ke repo yang sama
```

Kalau branch lokal kamu bukan `main`, ganti `main` dengan nama branch yang dipakai
(cek dengan `git branch`).

## Catatan penggunaan AI

Proyek ini dibuat dan dilanjutkan dengan bantuan AI (Freebuff).

- Sesi awal: `chat-freebuff.md`
- Sesi UTS: `chat-freebuff-uts.md`
- Sesi UAS: `chat-freebuff-uas.md` (salin percakapan sesi ini ke file tersebut)

Sebelum diunggah, ganti kata sandi, token, atau data rahasia apa pun di salinan chat
dengan `[disembunyikan]`.

## Catatan pribadi

Data contoh pada `database.sql` memakai toko fiktif "Toko Sembako Bu Ani".
Tidak ada password, token, atau data pribadi asli di dalam repositori ini.
