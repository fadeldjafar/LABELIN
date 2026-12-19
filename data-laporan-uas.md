# Laporan UAS White-Box Testing (Basis Path Testing) - Labelin

Mata kuliah: Implementasi dan Pengujian Perangkat Lunak
Tanggal pengujian: 19 Desember 2026
Lingkungan uji: Windows, PHP 8.3.33 (CLI), MySQL 8.4.3 (Laragon), tanpa mengubah data lama.

## 1. Fungsi yang diuji dan perilaku yang seharusnya

- **Nama fungsi:** `validasiProduk($nama, $harga, $satuan)`
- **Letak kode:** `functions.php` baris 12-43 (setelah perbaikan; sebelum perbaikan baris 12-37).
- **Pemanggil:** `proses.php` baris 49, di dalam perulangan setiap baris produk.
- **Nilai kembali:** string pesan error untuk pelanggaran pertama yang ditemukan, atau
  string kosong `''` jika data valid.

### Perilaku yang seharusnya (ditulis dari aturan aplikasi, sebelum menguji)

1. **Nama produk**
   - Spasi di awal dan akhir diabaikan.
   - Wajib diisi: kosong atau hanya spasi ditolak dengan pesan
     `Nama produk wajib diisi.`
   - Maksimal 30 karakter. Huruf beraksen (misalnya `é`) dihitung 1 karakter.
     Lebih dari 30 karakter ditolak dengan pesan
     `Nama produk maksimal 30 karakter (saat ini N karakter).`
2. **Harga**
   - Spasi di awal dan akhir diabaikan.
   - Wajib diisi dan harus berupa angka. Teks seperti `12abc` atau harga kosong
     ditolak dengan pesan `Harga harus berupa angka.`
   - Harus **bilangan bulat tidak negatif**: `0`, `1`, `5000`, dan seterusnya.
     Negatif seperti `-5000` ditolak dengan pesan `Harga tidak boleh negatif.`
   - Bentuk desimal (`1.5`) dan notasi ilmiah (`1e3`) bukan bilangan bulat, jadi
     harus ditolak dengan pesan `Harga harus berupa bilangan bulat.`
   - Harga disimpan apa adanya ke kolom `harga INT` (batas maksimal 2147483647).
     Harga di atas batas itu harus ditolak dengan pesan yang jelas, bukan dibiarkan
     lolos lalu gagal di database.
3. **Satuan**
   - Spasi di awal dan akhir diabaikan.
   - Wajib diisi. Kosong ditolak dengan pesan
     `Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).`
4. Jika semua aturan lolos, fungsi mengembalikan `''`.
5. Setiap aturan memakai pesan error yang unik supaya cabang yang dilewati bisa
   dilacak dari hasil aktual.

## 2. Kode fungsi, CFG, V(G), dan jalur independen (kode awal sebelum perbaikan)

### 2.1 Kode fungsi bernomor baris (sebelum perbaikan)

```php
12  function validasiProduk($nama, $harga, $satuan)
13  {
14      $nama   = trim($nama);
15      $harga  = trim($harga);
16      $satuan = trim($satuan);
17
18      if ($nama === '') {
19          // (1) nama kosong
20          return 'Nama produk wajib diisi.';
21      } else if (mb_strlen($nama) > MAX_NAMA_PRODUK) {
22          // (2) nama terlalu panjang
23          return 'Nama produk maksimal ' . MAX_NAMA_PRODUK . ' karakter (saat ini ' . mb_strlen($nama) . ' karakter).';
24      } else if (!is_numeric($harga)) {
25          // (3) harga bukan angka (termasuk harga kosong)
26          return 'Harga harus berupa angka.';
27      } else if ((float) $harga < 0) {
28          // (4) harga negatif
29          return 'Harga tidak boleh negatif.';
30      } else if ($satuan === '') {
31          // (5) satuan kosong
32          return 'Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).';
33      }
34
35      // Semua pemeriksaan lolos
36      return '';
37  }
```

Tidak ada kondisi gabungan (`&&` atau `||`) dan tidak ada perulangan. Setiap
pernyataan/keputusan menjadi satu simpul.

### 2.2 Tabel simpul

| Simpul | Jenis | Baris kode | Isi / keterangan |
|---|---|---|---|
| N1 | Proses | 14-16 | `trim` nama, harga, satuan (masuk fungsi) |
| N2 | Keputusan D1 | 18 | `$nama === ''` |
| N3 | Proses | 20 | `return 'Nama produk wajib diisi.'` |
| N4 | Keputusan D2 | 21 | `mb_strlen($nama) > MAX_NAMA_PRODUK` (30) |
| N5 | Proses | 23 | `return` pesan nama terlalu panjang |
| N6 | Keputusan D3 | 24 | `!is_numeric($harga)` |
| N7 | Proses | 26 | `return 'Harga harus berupa angka.'` |
| N8 | Keputusan D4 | 27 | `(float) $harga < 0` |
| N9 | Proses | 29 | `return 'Harga tidak boleh negatif.'` |
| N10 | Keputusan D5 | 30 | `$satuan === ''` |
| N11 | Proses | 32 | `return` pesan satuan wajib diisi |
| N12 | Proses | 36 | `return ''` (data valid) |
| N13 | Terminal | - | Selesai (END), semua `return` menuju ke sini |

### 2.3 Daftar sisi (panah)

| No | Dari | Ke | Kondisi |
|---|---|---|---|
| 1 | N1 | N2 | - |
| 2 | N2 | N3 | D1 benar (nama kosong) |
| 3 | N2 | N4 | D1 salah |
| 4 | N4 | N5 | D2 benar (nama > 30 karakter) |
| 5 | N4 | N6 | D2 salah |
| 6 | N6 | N7 | D3 benar (harga bukan angka) |
| 7 | N6 | N8 | D3 salah |
| 8 | N8 | N9 | D4 benar (harga negatif) |
| 9 | N8 | N10 | D4 salah |
| 10 | N10 | N11 | D5 benar (satuan kosong) |
| 11 | N10 | N12 | D5 salah |
| 12 | N3 | N13 | - |
| 13 | N5 | N13 | - |
| 14 | N7 | N13 | - |
| 15 | N9 | N13 | - |
| 16 | N11 | N13 | - |
| 17 | N12 | N13 | - |

Jumlah simpul **N = 13**, jumlah sisi **E = 17**.

### 2.4 Kode Mermaid CFG (salin ke mermaid.live)

```mermaid
flowchart TD
    N1["N1: trim nama, harga, satuan (14-16)"] --> N2{"N2: nama == '' ? (18)"}
    N2 -->|Ya| N3["N3: return 'Nama produk wajib diisi.' (20)"]
    N2 -->|Tidak| N4{"N4: mb_strlen(nama) > 30 ? (21)"}
    N4 -->|Ya| N5["N5: return pesan nama terlalu panjang (23)"]
    N4 -->|Tidak| N6{"N6: !is_numeric(harga) ? (24)"}
    N6 -->|Ya| N7["N7: return 'Harga harus berupa angka.' (26)"]
    N6 -->|Tidak| N8{"N8: (float) harga < 0 ? (27)"}
    N8 -->|Ya| N9["N9: return 'Harga tidak boleh negatif.' (29)"]
    N8 -->|Tidak| N10{"N10: satuan == '' ? (30)"}
    N10 -->|Ya| N11["N11: return pesan satuan wajib diisi (32)"]
    N10 -->|Tidak| N12["N12: return '' (36)"]
    N3 --> N13(["N13: selesai (END)"])
    N5 --> N13
    N7 --> N13
    N9 --> N13
    N11 --> N13
    N12 --> N13
```

### 2.5 Perhitungan kompleksitas siklomatik V(G)

| Cara | Perhitungan | Hasil |
|---|---|---|
| 1. `V(G) = E - N + 2` | `17 - 13 + 2` | **6** |
| 2. `V(G) = jumlah simpul keputusan + 1` | simpul keputusan: N2, N4, N6, N8, N10 = 5; `5 + 1` | **6** |
| 3. `V(G) = jumlah region` | 5 region tertutup (satu untuk tiap keputusan) + 1 region luar | **6** |

Ketiga cara menghasilkan **V(G) = 6**.

### 2.6 Daftar jalur independen (6 jalur)

| ID | Urutan simpul | Kondisi yang dilalui |
|---|---|---|
| P1 | N1 -> N2 -> N3 -> N13 | Nama kosong |
| P2 | N1 -> N2 -> N4 -> N5 -> N13 | Nama lebih dari 30 karakter |
| P3 | N1 -> N2 -> N4 -> N6 -> N7 -> N13 | Harga bukan angka |
| P4 | N1 -> N2 -> N4 -> N6 -> N8 -> N9 -> N13 | Harga negatif |
| P5 | N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N11 -> N13 | Satuan kosong |
| P6 | N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N13 | Semua data valid |

## 3. Masukan, hasil yang diharapkan, hasil aktual, dan cabang yang dilewati

Hasil yang diharapkan ditulis di `uji/uji_validasi.php` sebelum skrip dijalankan.
Cabang yang dilewati dibaca dari pesan error yang unik tiap cabang.

### 3.1 Uji jalur independen (sebelum perbaikan)

Perintah: `php uji/uji_validasi.php` (keluaran lengkap: `bukti/log-uas-sebelum.txt`).

| ID | Urutan simpul | Masukan (nama; harga; satuan) | Hasil diharapkan | Hasil aktual | Cabang yang dilewati | Status |
|---|---|---|---|---|---|---|
| P1 | N1-N2-N3-N13 | `""`; `"5000"`; `"pcs"` | `Nama produk wajib diisi.` | `Nama produk wajib diisi.` | D1 benar -> N3 | LULUS |
| P2 | N1-N2-N4-N5-N13 | `"A"` x 31; `"5000"`; `"pcs"` | `Nama produk maksimal 30 karakter (saat ini 31 karakter).` | sama | D2 benar -> N5 | LULUS |
| P3 | N1-N2-N4-N6-N7-N13 | `"Kopi"`; `"12abc"`; `"pcs"` | `Harga harus berupa angka.` | `Harga harus berupa angka.` | D3 benar -> N7 | LULUS |
| P4 | N1-N2-N4-N6-N8-N9-N13 | `"Kopi"`; `"-5000"`; `"pcs"` | `Harga tidak boleh negatif.` | `Harga tidak boleh negatif.` | D4 benar -> N9 | LULUS |
| P5 | N1-N2-N4-N6-N8-N10-N11-N13 | `"Kopi"`; `"5000"`; `""` | `Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).` | sama | D5 benar (satuan kosong) -> N11 | LULUS |
| P6 | N1-N2-N4-N6-N8-N10-N12-N13 | `"Kopi"`; `"5000"`; `"pcs"` | `""` | `""` | semua keputusan salah -> N12 | LULUS |

Ringkasan: 6 jalur, 6 LULUS, 0 GAGAL.

### 3.2 Jalur yang tidak dapat dijalankan

Tidak ada. Semua 6 jalur independen bisa dijalankan dengan masukan nyata. Alasannya:
setiap kondisi hanya bergantung pada data masukan, tidak ada kondisi gabungan, tidak ada
perulangan, dan setiap cabang benar/salah dapat dipenuhi tanpa saling bertentangan.
Semua pernyataan juga dapat dijangkau (tidak ada kode mati).

### 3.3 Uji jalur lewat formulir sungguhan (sebelum perbaikan)

Metode: `POST` ke `proses.php` lewat HTTP (server PHP lokal), lalu ikuti redirect
(`index.php` atau `hasil.php?id=...`) dan periksa tabel database. Log lengkap:
`bukti/log-uas-form-sebelum.txt`.

| Kasus | Jalur / masukan | Hasil aktual sebelum perbaikan | Baris DB bertambah? |
|---|---|---|---|
| F1 | P1: nama kosong | Kembali ke `index.php`, pesan `Baris 1: Nama produk wajib diisi.` | Tidak |
| F2 | P2: nama 31 karakter | Kembali ke `index.php`, pesan `Baris 1: Nama produk maksimal 30 karakter (saat ini 31 karakter).` | Tidak |
| F3 | P3: harga `12abc` | Kembali ke `index.php`, pesan `Baris 1: Harga harus berupa angka.` | Tidak |
| F4 | P4: harga `-5000` | Kembali ke `index.php`, pesan `Baris 1: Harga tidak boleh negatif.` | Tidak |
| F5 | P5: satuan kosong | Kembali ke `index.php`, pesan `Baris 1: Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).` | Tidak |
| F6 | P6: valid (`Kopi`, `5000`, `pcs`) | Redirect `hasil.php?id=14`, label `Kopi` / `Rp 5.000` tampil | Ya (batch 14, 1 produk) |
| F7 | Cacat: harga `1.5` | Redirect `hasil.php?id=15`, label `Kopi` / `Rp 1` (harga tersimpan 1) | Ya (batch 15, harga 1) |
| F8 | Cacat: harga `1e3` | Redirect `hasil.php?id=16`, label `Kopi` / `Rp 1.000` (harga tersimpan 1000) | Ya (batch 16, harga 1000) |
| F9 | Cacat: harga `99999999999999999999` | Kembali ke `index.php`, pesan `Gagal menyimpan ke database: SQLSTATE[22003]: Numeric value out of range: 1264 Out of range value for column 'harga' at row 1` | Tidak (transaksi dibatalkan) |
| F10 | Harga kosong | Kembali ke `index.php`, pesan `Baris 1: Harga harus berupa angka.` | Tidak |
| F11 | Nama beraksen `Kopi Café Spesial` (dikirim UTF-8) | Redirect `hasil.php?id=18`, label `Kopi Café Spesial` / `Rp 5.000` tampil | Ya (batch 18) |

Catatan F11: teks beraksen harus dikirim sebagai UTF-8 (sama seperti browser).
Percobaan pertama dengan argumen curl Windows mengirim byte Latin-1 (`0xE9`) dan
ditolak MySQL; itu kesalahan alat uji, bukan kesalahan aplikasi. Setelah dikirim
UTF-8 (`C3 A9`), nama tampil dan tersimpan dengan benar.

### 3.4 Perilaku fungsi yang berhasil diperiksa (sebelum perbaikan)

- Enam cabang berjalan sesuai aturan: nama kosong ditolak, nama 31 karakter ditolak,
  harga bukan angka ditolak, harga negatif ditolak, satuan kosong ditolak, dan data
  valid mengembalikan `''` lalu tersimpan.
- Spasi di awal/akhir nama, harga, dan satuan diabaikan (`trim`), sehingga nama berisi
  spasi saja ditolak (C1, LULUS).
- Harga `12abc` dan harga kosong ditolak oleh `is_numeric` (C2 dan C6, LULUS).
- Nama beraksen `Kopi Café Spesial` diterima dan tersimpan benar di database utf8mb4
  (C7 dan F11, LULUS).
- Lewat formulir, data tidak valid tidak menambah baris di database dan pesan error
  tampil di `index.php`; data valid diarahkan ke `hasil.php` dengan label yang benar.

Namun, pencarian cacat menemukan 3 masukan yang seharusnya ditolak tetapi diterima
fungsi (lihat bagian 4).

## 4. Cacat, penyebab, perbaikan, dan hasil uji ulang

### 4.1 Daftar cacat

| No | Masukan | Perilaku seharusnya | Hasil aktual sebelum perbaikan | Status |
|---|---|---|---|---|
| 1 | harga `1.5` | Ditolak: `Harga harus berupa bilangan bulat.` | Fungsi mengembalikan `''` (dianggap valid); lewat formulir tersimpan harga `1` dan tampil `Rp 1` (F7) | Cacat |
| 2 | harga `1e3` | Ditolak: `Harga harus berupa bilangan bulat.` | Fungsi mengembalikan `''`; lewat formulir tersimpan harga `1000` dan tampil `Rp 1.000` (F8) | Cacat |
| 3 | harga `99999999999999999999` | Ditolak dengan pesan jelas karena melebihi batas kolom `INT` | Fungsi mengembalikan `''`; lewat formulir gagal saat `INSERT` dengan pesan error SQL `SQLSTATE[22003] ... Out of range value for column 'harga'` (F9) | Cacat |

Masukan lain yang dicoba **bukan cacat**: nama berisi spasi saja (ditolak, C1),
harga `12abc` (ditolak, C2/C6), harga kosong (ditolak, C6), dan nama beraksen
(diterima dan tersimpan benar, C7/C7a/F11).

### 4.2 Penyebab cacat

1. **Cacat 1 dan 2 (`1.5` dan `1e3`)** - baris 24 dan 27 pada kode awal:
   - Baris 24 memakai `!is_numeric($harga)`. Fungsi `is_numeric()` di PHP menganggap
     `"1.5"` dan `"1e3"` sebagai angka, jadi keduanya lolos.
   - Baris 27 hanya memeriksa `(float) $harga < 0`, jadi bilangan positif tidak
     bulat tetap lolos.
   - Tidak ada pemeriksaan bahwa harga berupa bilangan bulat. Akibatnya di
     `proses.php` baris 85, `(int) $produk['harga']` memotong `"1.5"` menjadi `1`
     dan mengubah `"1e3"` menjadi `1000`.
2. **Cacat 3 (harga sangat besar)** - tidak ada batas atas di fungsi:
   - `is_numeric("99999999999999999999")` bernilai benar dan nilainya tidak negatif,
     jadi fungsi mengembalikan `''`.
   - Kolom `produk_label.harga` bertipe `INT` (maksimal 2147483647). Saat
     `proses.php` mencoba menyimpan, MySQL strict mode menolak dengan
     `SQLSTATE[22003]` dan pengguna melihat pesan teknis database.

### 4.3 Perbaikan seminimal mungkin

Perbaikan hanya di `functions.php`: menambah dua cabang `else if` setelah
pemeriksaan harga negatif. File lain tidak diubah untuk perbaikan cacat ini.

```php
12  function validasiProduk($nama, $harga, $satuan)
13  {
14      $nama   = trim($nama);
15      $harga  = trim($harga);
16      $satuan = trim($satuan);
17
18      if ($nama === '') {
19          // (1) nama kosong
20          return 'Nama produk wajib diisi.';
21      } else if (mb_strlen($nama) > MAX_NAMA_PRODUK) {
22          // (2) nama terlalu panjang
23          return 'Nama produk maksimal ' . MAX_NAMA_PRODUK . ' karakter (saat ini ' . mb_strlen($nama) . ' karakter).';
24      } else if (!is_numeric($harga)) {
25          // (3) harga bukan angka (termasuk harga kosong)
26          return 'Harga harus berupa angka.';
27      } else if ((float) $harga < 0) {
28          // (4) harga negatif
29          return 'Harga tidak boleh negatif.';
30      } else if (!preg_match('/^[0-9]+$/', $harga)) {
31          // (5) harga bukan bilangan bulat (contoh: 1.5, 1e3, +5000, -0)
32          return 'Harga harus berupa bilangan bulat.';
33      } else if ((float) $harga > 2147483647) {
34          // (6) harga melebihi batas kolom INT (2147483647) di database
35          return 'Harga terlalu besar (maksimal 2147483647).';
36      } else if ($satuan === '') {
37          // (7) satuan kosong
38          return 'Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).';
39      }
40
41      // Semua pemeriksaan lolos
42      return '';
43  }
```

Alasan perbaikan:

- Cabang baru `(5)` memakai `preg_match('/^[0-9]+$/', $harga)` supaya harga hanya
  boleh berisi angka 0-9. Pemeriksaan ini diletakkan **setelah** pemeriksaan negatif
  agar `-5000` tetap mendapat pesan `Harga tidak boleh negatif.` seperti sebelumnya.
  `(float)` tetap dipakai di pemeriksaan negatif dan batas atas supaya angka sangat
  panjang tidak meluap saat dikonversi ke integer.
- Cabang baru `(6)` menolak harga di atas 2147483647, yaitu batas kolom `INT`, agar
  harga tidak pernah diterima lalu gagal atau terpotong saat disimpan.
- Semua pesan error lama dan urutan pemeriksaan lama tidak berubah.

### 4.4 CFG sesudah perbaikan (V(G) = 8)

Karena ada dua keputusan baru, CFG bertambah dua simpul keputusan dan dua simpul
`return`, sehingga jumlah jalur independen naik dari 6 menjadi 8.

| Simpul | Jenis | Baris kode baru | Isi / keterangan |
|---|---|---|---|
| N1 | Proses | 14-16 | `trim` nama, harga, satuan |
| N2 | Keputusan D1 | 18 | `$nama === ''` |
| N3 | Proses | 20 | `return 'Nama produk wajib diisi.'` |
| N4 | Keputusan D2 | 21 | `mb_strlen($nama) > 30` |
| N5 | Proses | 23 | `return` pesan nama terlalu panjang |
| N6 | Keputusan D3 | 24 | `!is_numeric($harga)` |
| N7 | Proses | 26 | `return 'Harga harus berupa angka.'` |
| N8 | Keputusan D4 | 27 | `(float) $harga < 0` |
| N9 | Proses | 29 | `return 'Harga tidak boleh negatif.'` |
| N10 | Keputusan D5 (baru) | 30 | `!preg_match('/^[0-9]+$/', $harga)` |
| N11 | Proses (baru) | 32 | `return 'Harga harus berupa bilangan bulat.'` |
| N12 | Keputusan D6 (baru) | 33 | `(float) $harga > 2147483647` |
| N13 | Proses (baru) | 35 | `return 'Harga terlalu besar (maksimal 2147483647).'` |
| N14 | Keputusan D7 | 36 | `$satuan === ''` |
| N15 | Proses | 38 | `return` pesan satuan wajib diisi |
| N16 | Proses | 42 | `return ''` (data valid) |
| N17 | Terminal | - | Selesai (END) |

Daftar sisi sesudah perbaikan:

| No | Dari | Ke | Kondisi |
|---|---|---|---|
| 1 | N1 | N2 | - |
| 2 | N2 | N3 | D1 benar |
| 3 | N2 | N4 | D1 salah |
| 4 | N4 | N5 | D2 benar |
| 5 | N4 | N6 | D2 salah |
| 6 | N6 | N7 | D3 benar |
| 7 | N6 | N8 | D3 salah |
| 8 | N8 | N9 | D4 benar |
| 9 | N8 | N10 | D4 salah |
| 10 | N10 | N11 | D5 benar (bukan bilangan bulat) |
| 11 | N10 | N12 | D5 salah |
| 12 | N12 | N13 | D6 benar (harga > 2147483647) |
| 13 | N12 | N14 | D6 salah |
| 14 | N14 | N15 | D7 benar (satuan kosong) |
| 15 | N14 | N16 | D7 salah |
| 16 | N3 | N17 | - |
| 17 | N5 | N17 | - |
| 18 | N7 | N17 | - |
| 19 | N9 | N17 | - |
| 20 | N11 | N17 | - |
| 21 | N13 | N17 | - |
| 22 | N15 | N17 | - |
| 23 | N16 | N17 | - |

Jumlah simpul **N = 17**, jumlah sisi **E = 23**, simpul keputusan = 7
(N2, N4, N6, N8, N10, N12, N14).

```mermaid
flowchart TD
    N1["N1: trim nama, harga, satuan (14-16)"] --> N2{"N2: nama == '' ? (18)"}
    N2 -->|Ya| N3["N3: return 'Nama produk wajib diisi.' (20)"]
    N2 -->|Tidak| N4{"N4: mb_strlen(nama) > 30 ? (21)"}
    N4 -->|Ya| N5["N5: return pesan nama terlalu panjang (23)"]
    N4 -->|Tidak| N6{"N6: !is_numeric(harga) ? (24)"}
    N6 -->|Ya| N7["N7: return 'Harga harus berupa angka.' (26)"]
    N6 -->|Tidak| N8{"N8: (float) harga < 0 ? (27)"}
    N8 -->|Ya| N9["N9: return 'Harga tidak boleh negatif.' (29)"]
    N8 -->|Tidak| N10{"N10: harga bukan angka 0-9? (30)"}
    N10 -->|Ya| N11["N11: return 'Harga harus berupa bilangan bulat.' (32)"]
    N10 -->|Tidak| N12{"N12: (float) harga > 2147483647 ? (33)"}
    N12 -->|Ya| N13["N13: return 'Harga terlalu besar (maksimal 2147483647).' (35)"]
    N12 -->|Tidak| N14{"N14: satuan == '' ? (36)"}
    N14 -->|Ya| N15["N15: return pesan satuan wajib diisi (38)"]
    N14 -->|Tidak| N16["N16: return '' (42)"]
    N3 --> N17(["N17: selesai (END)"])
    N5 --> N17
    N7 --> N17
    N9 --> N17
    N11 --> N17
    N13 --> N17
    N15 --> N17
    N16 --> N17
```

| Cara menghitung V(G) | Perhitungan | Hasil |
|---|---|---|
| `V(G) = E - N + 2` | `23 - 17 + 2` | **8** |
| `V(G) = jumlah simpul keputusan + 1` | `7 + 1` | **8** |
| `V(G) = jumlah region` | 7 region tertutup + 1 region luar | **8** |

Ketiga cara menghasilkan **V(G) = 8**.

### 4.5 Jalur independen sesudah perbaikan (8 jalur)

| ID | Urutan simpul | Kondisi yang dilalui |
|---|---|---|
| P1 | N1 -> N2 -> N3 -> N17 | Nama kosong |
| P2 | N1 -> N2 -> N4 -> N5 -> N17 | Nama lebih dari 30 karakter |
| P3 | N1 -> N2 -> N4 -> N6 -> N7 -> N17 | Harga bukan angka |
| P4 | N1 -> N2 -> N4 -> N6 -> N8 -> N9 -> N17 | Harga negatif |
| P5 | N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N11 -> N17 | Harga bukan bilangan bulat (`1.5`) |
| P6 | N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N13 -> N17 | Harga lebih dari 2147483647 |
| P7 | N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N14 -> N15 -> N17 | Satuan kosong |
| P8 | N1 -> N2 -> N4 -> N6 -> N8 -> N10 -> N12 -> N14 -> N16 -> N17 | Semua data valid |

Tidak ada jalur yang mustahil: kedelapan jalur dapat dijalankan dengan masukan nyata
(lihat tabel uji ulang di bawah).

### 4.6 Hasil uji ulang semua jalur (sesudah perbaikan)

Perintah: `php uji/uji_validasi.php` (keluaran lengkap: `bukti/log-uas-sesudah.txt`).

| ID | Urutan simpul | Masukan (nama; harga; satuan) | Hasil diharapkan | Hasil aktual | Cabang yang dilewati | Status |
|---|---|---|---|---|---|---|
| P1 | N1-N2-N3-N17 | `""`; `"5000"`; `"pcs"` | `Nama produk wajib diisi.` | sama | D1 benar -> N3 | LULUS |
| P2 | N1-N2-N4-N5-N17 | `"A"` x 31; `"5000"`; `"pcs"` | `Nama produk maksimal 30 karakter (saat ini 31 karakter).` | sama | D2 benar -> N5 | LULUS |
| P3 | N1-N2-N4-N6-N7-N17 | `"Kopi"`; `"12abc"`; `"pcs"` | `Harga harus berupa angka.` | sama | D3 benar -> N7 | LULUS |
| P4 | N1-N2-N4-N6-N8-N9-N17 | `"Kopi"`; `"-5000"`; `"pcs"` | `Harga tidak boleh negatif.` | sama | D4 benar -> N9 | LULUS |
| P5 | N1-N2-N4-N6-N8-N10-N11-N17 | `"Kopi"`; `"1.5"`; `"pcs"` | `Harga harus berupa bilangan bulat.` | `Harga harus berupa bilangan bulat.` | D5 benar -> N11 | LULUS |
| P6 | N1-N2-N4-N6-N8-N10-N12-N13-N17 | `"Kopi"`; `"99999999999999999999"`; `"pcs"` | `Harga terlalu besar (maksimal 2147483647).` | sama | D6 benar -> N13 | LULUS |
| P7 | N1-N2-N4-N6-N8-N10-N12-N14-N15-N17 | `"Kopi"`; `"5000"`; `""` | `Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).` | sama | D7 benar -> N15 | LULUS |
| P8 | N1-N2-N4-N6-N8-N10-N12-N14-N16-N17 | `"Kopi"`; `"5000"`; `"pcs"` | `""` | `""` | semua keputusan salah -> N16 | LULUS |

Ringkasan: 8 jalur, 8 LULUS, 0 GAGAL.

Uji ulang kasus cacat dan nilai batas harga (bagian B di log yang sama):

| ID | Masukan (nama; harga; satuan) | Hasil diharapkan | Hasil aktual | Status |
|---|---|---|---|---|
| C1 | `"   "`; `"5000"`; `"pcs"` | `Nama produk wajib diisi.` | sama | LULUS |
| C2 | `"Kopi"`; `"12abc"`; `"pcs"` | `Harga harus berupa angka.` | sama | LULUS |
| C3 | `"Kopi"`; `"1.5"`; `"pcs"` | `Harga harus berupa bilangan bulat.` | sama | LULUS |
| C4 | `"Kopi"`; `"1e3"`; `"pcs"` | `Harga harus berupa bilangan bulat.` | sama | LULUS |
| C5 | `"Kopi"`; `"99999999999999999999"`; `"pcs"` | `Harga terlalu besar (maksimal 2147483647).` | sama | LULUS |
| C5a | `"Kopi"`; `"2147483647"`; `"pcs"` (tepat di batas) | `""` (valid) | `""` | LULUS |
| C5b | `"Kopi"`; `"2147483648"`; `"pcs"` (satu di atas batas) | `Harga terlalu besar (maksimal 2147483647).` | sama | LULUS |
| C6 | `"Kopi"`; `""`; `"pcs"` | `Harga harus berupa angka.` | sama | LULUS |
| C7 | `"Kopi Café Spesial"`; `"5000"`; `"pcs"` | `""` (valid) | `""` | LULUS |
| C7a | `"é"` x 30; `"5000"`; `"pcs"` | `""` (valid) | `""` | LULUS |
| C7b | `"é"` x 31; `"5000"`; `"pcs"` | `Nama produk maksimal 30 karakter (saat ini 31 karakter).` | sama | LULUS |

Ringkasan: 11 kasus, 11 LULUS, 0 GAGAL.

### 4.7 Uji ulang lewat formulir sungguhan (sesudah perbaikan)

Log lengkap: `bukti/log-uas-form-sesudah.txt`.

| Kasus | Masukan | Hasil aktual sesudah perbaikan | Baris DB bertambah? |
|---|---|---|---|
| F1 / P1 | nama kosong | `Baris 1: Nama produk wajib diisi.` | Tidak |
| F2 / P2 | nama 31 karakter | `Baris 1: Nama produk maksimal 30 karakter (saat ini 31 karakter).` | Tidak |
| F3 / P3 | harga `12abc` | `Baris 1: Harga harus berupa angka.` | Tidak |
| F4 / P4 | harga `-5000` | `Baris 1: Harga tidak boleh negatif.` | Tidak |
| F5 / P5 | harga `1.5` | `Baris 1: Harga harus berupa bilangan bulat.` | Tidak |
| F6 / P6 | harga `99999999999999999999` | `Baris 1: Harga terlalu besar (maksimal 2147483647).` | Tidak |
| F7 / P7 | satuan kosong | `Baris 1: Satuan wajib diisi (contoh: pcs, kg, liter, bungkus).` | Tidak |
| F8 / P8 | `Kopi`, `5000`, `pcs` | Redirect `hasil.php?id=19`, `Kopi` / `Rp 5.000` | Ya (batch 19) |
| F9 | harga `1e3` | `Baris 1: Harga harus berupa bilangan bulat.` | Tidak |
| F10 | harga kosong | `Baris 1: Harga harus berupa angka.` | Tidak |
| F11 | harga `2147483647` (batas) | Redirect `hasil.php?id=20`, `Kopi` / `Rp 2.147.483.647` | Ya (batch 20) |
| F12 | harga `2147483648` | `Baris 1: Harga terlalu besar (maksimal 2147483647).` | Tidak |
| F13 | nama `Kopi Café Spesial` | Redirect `hasil.php?id=21`, `Kopi Café Spesial` / `Rp 5.000` | Ya (batch 21) |

Sebelum F1 di bagian sesudah, database berisi 11 batch dan 68 produk (data lama 7 batch
+ 4 batch uji sebelum perbaikan: id 14, 15, 16, 18). Setelah semua kasus sesudah
perbaikan, database berisi 14 batch dan 71 produk. Jadi hanya 3 kasus valid yang
menambah data; semua kasus yang ditolak tidak menambah baris.

### 4.8 Perilaku fungsi yang berhasil diperiksa (sesudah perbaikan)

- Semua 8 cabang diperiksa: nama kosong, nama lebih dari 30 karakter, harga bukan
  angka, harga negatif, harga bukan bilangan bulat, harga melebihi batas `INT`,
  satuan kosong, dan data valid.
- Cacat 1 dan 2 diperbaiki: `1.5` dan `1e3` sekarang ditolak dengan pesan
  `Harga harus berupa bilangan bulat.` dan tidak ada data yang tersimpan.
- Cacat 3 diperbaiki: harga sangat besar ditolak dengan pesan
  `Harga terlalu besar (maksimal 2147483647).` Sebagai batas, `2147483647` diterima
  dan tersimpan tepat, sedangkan `2147483648` ditolak.
- Perilaku lama tetap sama: nama kosong, nama 31 karakter, `12abc`, `-5000`, harga
  kosong, dan satuan kosong tetap ditolak dengan pesan yang sama; nama beraksen tetap
  diterima dan tersimpan benar (30 karakter beraksen diterima, 31 karakter ditolak).
- Lewat formulir, semua kasus tidak valid menampilkan pesan di `index.php` tanpa
  menambah baris di database; kasus valid diarahkan ke `hasil.php` dengan label benar.

### 4.9 Batasan pengujian

- Pengujian dijalankan di PHP 8.3.33 dan MySQL 8.4.3 (Windows). Aplikasi belum
  dijalankan langsung di hosting InfinityFree dan belum dijalankan di PHP 7.4 asli.
  Pemeriksaan kompatibilitas PHP 7.4 dilakukan dengan membaca kode (`php -l` lulus;
  tidak ada sintaks khusus PHP 8).
- Skrip `uji/uji_validasi.php` menguji fungsi tanpa database. Jika `config.php` belum
  dimuat, konstanta `MAX_NAMA_PRODUK` diisi 30 di skrip (sama dengan `config.php`).
- Data uji formulir tersimpan di database lokal `labelin` (batch id 14, 15, 16, 18
  sebelum perbaikan; 19, 20, 21 sesudah perbaikan). Data lama tidak diubah atau dihapus.
