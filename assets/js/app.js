// app.js - tambah/hapus baris produk dan isi data contoh

document.addEventListener('DOMContentLoaded', function () {
    var tbody      = document.getElementById('daftar-produk');
    var tombolTambah = document.getElementById('tambah-baris');
    var tombolContoh = document.getElementById('isi-contoh');
    var infoJumlah   = document.getElementById('info-jumlah');

    if (!tbody) {
        return;
    }

    var maksProduk = parseInt(tbody.getAttribute('data-maks'), 10) || 20;

    // Membuat satu baris formulir produk
    function buatBaris(nama, harga, satuan) {
        var tr = document.createElement('tr');
        tr.innerHTML =
            '<td><input type="text" class="form-control" name="nama_produk[]" placeholder="Nama produk"></td>' +
            '<td><input type="text" inputmode="numeric" class="form-control" name="harga[]" placeholder="15000"></td>' +
            '<td><input type="text" class="form-control" name="satuan[]" placeholder="pcs"></td>' +
            '<td><button type="button" class="btn btn-outline-danger btn-sm hapus-baris">Hapus</button></td>';

        // Isi nilai kalau diberikan
        tr.querySelector('input[name="nama_produk[]"]').value = nama || '';
        tr.querySelector('input[name="harga[]"]').value = harga || '';
        tr.querySelector('input[name="satuan[]"]').value = satuan || '';

        return tr;
    }

    // Memperbarui keterangan jumlah baris
    function perbaruiInfo() {
        var jumlah = tbody.querySelectorAll('tr').length;
        var teks = jumlah + ' baris';

        if (jumlah > maksProduk) {
            teks = jumlah + ' baris (melebihi batas maksimal ' + maksProduk + ')';
            infoJumlah.className = 'text-danger small ms-auto';
        } else {
            infoJumlah.className = 'text-muted small ms-auto';
        }

        infoJumlah.textContent = teks;

        // Tombol hapus dimatikan kalau tinggal satu baris
        var tombolHapus = tbody.querySelectorAll('.hapus-baris');
        for (var i = 0; i < tombolHapus.length; i++) {
            tombolHapus[i].disabled = (jumlah <= 1);
        }
    }

    // Tombol "+ Tambah Baris"
    // Sengaja tidak dibatasi 20 baris di JavaScript, supaya dosen bisa
    // mencoba 21 baris dan melihat pesan error dari sisi server.
    tombolTambah.addEventListener('click', function () {
        tbody.appendChild(buatBaris('', '', ''));
        perbaruiInfo();
    });

    // Tombol hapus per baris (pakai event delegation)
    tbody.addEventListener('click', function (e) {
        if (e.target.classList.contains('hapus-baris')) {
            if (tbody.querySelectorAll('tr').length > 1) {
                e.target.closest('tr').remove();
                perbaruiInfo();
            }
        }
    });

    // Tombol "Isi Data Contoh"
    // Membuat sejumlah baris sesuai kolom "Jumlah baris contoh" (default 6).
    // Dipakai untuk memudahkan pengujian batas, misalnya 19, 20, atau 21 baris.
    tombolContoh.addEventListener('click', function () {
        var inputJumlah = document.getElementById('jumlah-contoh');
        var jumlah = parseInt(inputJumlah ? inputJumlah.value : '6', 10);

        // Kalau kosong atau bukan angka, anggap 6. Kalau kurang dari 1, anggap 1.
        if (isNaN(jumlah) || jumlah === 0) {
            jumlah = 6;
        }
        if (jumlah < 1) {
            jumlah = 1;
        }

        // Kosongkan dulu, lalu isi "Produk 1", "Produk 2", ... harga 5000, satuan pcs
        tbody.innerHTML = '';
        for (var i = 1; i <= jumlah; i++) {
            tbody.appendChild(buatBaris('Produk ' + i, '5000', 'pcs'));
        }

        // Nama toko diisi "Toko Uji"
        var namaToko = document.getElementById('nama_toko');
        if (namaToko) {
            namaToko.value = 'Toko Uji';
        }

        perbaruiInfo();
    });

    perbaruiInfo();
});

// --- Pilihan jumlah kolom cetak di hasil.php (2, 3, atau 4 kolom) ---
// Cukup mengubah gaya grid lewat JavaScript, tidak disimpan ke database.
document.addEventListener('DOMContentLoaded', function () {
    var pilihKolom = document.getElementById('pilih-kolom');
    var grid = document.querySelector('.label-grid');

    if (!pilihKolom || !grid) {
        return;
    }

    function aturKolom(kolom) {
        grid.style.gridTemplateColumns = 'repeat(' + kolom + ', 1fr)';
    }

    pilihKolom.addEventListener('change', function () {
        aturKolom(pilihKolom.value);
    });

    // Terapkan pilihan awal (default 3 kolom dari HTML)
    aturKolom(pilihKolom.value);
});
