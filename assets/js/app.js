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
    tombolContoh.addEventListener('click', function () {
        var contoh = [
            ['Beras Premium 5 kg', '68000', 'karung'],
            ['Minyak Goreng 2 L', '32000', 'pouch'],
            ['Gula Pasir 1 kg', '17000', 'bungkus'],
            ['Telur Ayam', '28000', 'kg'],
            ['Kecap Manis 520 ml', '21000', 'botol'],
            ['Sabun Cuci 800 g', '14500', 'pcs']
        ];

        // Kosongkan dulu, lalu isi dengan data contoh
        tbody.innerHTML = '';
        for (var i = 0; i < contoh.length; i++) {
            tbody.appendChild(buatBaris(contoh[i][0], contoh[i][1], contoh[i][2]));
        }

        var namaToko = document.getElementById('nama_toko');
        if (namaToko && namaToko.value === '') {
            namaToko.value = 'Toko Sembako Bu Ani';
        }

        perbaruiInfo();
    });

    perbaruiInfo();
});
