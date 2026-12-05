# Dokumentasi PPDB Online

## 1. Instalasi

1. Pastikan XAMPP Apache dan MySQL aktif.
2. Letakkan folder `ppdb` di `C:\xampp\htdocs\TUGAS_PAK_IBNU\`.
3. Buka phpMyAdmin di `http://localhost/phpmyadmin`.
4. Import `database/db_ppdb.sql`.
5. Buka `http://localhost/TUGAS_PAK_IBNU/ppdb/`.

Alternatif import melalui MySQL:

```text
C:\xampp\mysql\bin\mysql.exe -u root < C:\xampp\htdocs\TUGAS_PAK_IBNU\ppdb\database\db_ppdb.sql
```

## 2. Struktur Folder

- `index.php`: halaman utama.
- `formulir.php`: formulir dan ringkasan Bootstrap Modal.
- `proses_pendaftaran.php`: validasi server dan penyimpanan PDO.
- `hasil.php`: bukti pendaftaran dari database.
- `config/koneksi.php`: koneksi PDO.
- `database/db_ppdb.sql`: skema database.
- `assets/css/style.css`: tampilan responsif.
- `assets/js/script.js`: validasi dan lima event wajib.
- `dokumentasi/`: panduan, diagram, checklist, dan screenshot.

## 3. Kelima Event JavaScript

1. **onclick** pada `#btn-konfirmasi`: memvalidasi formulir dan membuka modal ringkasan.
2. **onchange** pada `#jurusan`: menampilkan penjelasan RPL atau TKJ.
3. **oninput** pada `#nama_lengkap`: memperbarui jumlah karakter dan status input.
4. **onsubmit** pada `#form-ppdb`: memvalidasi semua data dan mencegah submit tidak valid.
5. **onkeyup** pada `#nisn`: memeriksa jumlah dan format digit secara langsung.

Semua event dipasang melalui `addEventListener()` di `assets/js/script.js`.

## 4. Prepared Statement

Penyimpanan menggunakan PDO dengan parameter bernama. Input tidak digabungkan ke string SQL. Contoh:

```php
$stmt = $koneksi->prepare(
    'INSERT INTO pendaftaran (nama_lengkap, nisn) VALUES (:nama_lengkap, :nisn)'
);
$stmt->execute([
    ':nama_lengkap' => $namaLengkap,
    ':nisn' => $nisn,
]);
```

## 5. Pengujian Singkat

1. Buka halaman utama.
2. Klik Daftar.
3. Uji data kosong, NISN 9 atau 11 digit, huruf pada NISN, nomor HP tidak valid, dan tanggal masa depan.
4. Pilih RPL dan TKJ untuk menguji informasi jurusan.
5. Isi data valid lalu tampilkan modal dan batalkan untuk memastikan data tetap ada.
6. Kirim dan periksa row baru di phpMyAdmin.
7. Kirim ulang NISN yang sama untuk menguji duplikat.
8. Buka `hasil.php` langsung untuk menguji sesi yang tidak valid.

## 6. PHP Syntax Check

```text
cd C:\xampp\htdocs\TUGAS_PAK_IBNU\ppdb
php -l index.php
php -l formulir.php
php -l proses_pendaftaran.php
php -l hasil.php
php -l config/koneksi.php
```
