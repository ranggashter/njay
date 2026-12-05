# Dokumentasi Aplikasi PPDB Online - SMK PGRI 2 PONOROGO

Sistem pendaftaran peserta didik baru berbasis web (PHP Native + MySQL + Bootstrap 5), siap dijalankan di XAMPP.

## 1. Identitas aplikasi
- Nama sekolah: SMK PGRI 2 PONOROGO
- Nama aplikasi: PPDB Online
- Tagline: Langkah Awal Menuju Masa Depan
- Pilihan jurusan: RPL (Rekayasa Perangkat Lunak), TKJ (Teknik Komputer dan Jaringan)

## 2. Persyaratan server
- XAMPP (Apache + MySQL/MariaDB)
- PHP 7.4 ke atas (dikembangkan dengan PHP 8.2.12, ekstensi `pdo_mysql` aktif)
- Browser modern untuk menampilkan Bootstrap 5

## 3. Cara instalasi & menjalankan di XAMPP

### 3.1 Letakkan project di htdocs
Pindahkan seluruh folder project (contoh: `UJIAN_PPDB_NAMA_SISWA`) ke `C:\xampp\htdocs\`.

### 3.2 Buat database MySQL
Pilihan A (phpMyAdmin):
1. Buka http://localhost/phpmyadmin
2. Buat database baru bernama `db_ppdb`, encoding `utf8mb4_unicode_ci`
3. Pilih database `db_ppdb` > **Import** > pilih file `database/db_ppdb.sql` > klik **Go**

Pilihan B (CLI):
```
mysql -u root < database/db_ppdb.sql
```

### 3.3 Konfigurasi koneksi
Buka `config/koneksi.php`. Default XAMPP sudah benar (host `localhost`, database `db_ppdb`, user `root`, password kosong). Ubah jika environment Anda berbeda.

### 3.4 Jalankan
1. Nyalakan Apache dan MySQL di XAMPP Control Panel.
2. Buka browser: `http://localhost/UJIAN_PPDB_NAMA_SISWA/index.php`

## 4. Struktur folder
```
UJIAN_PPDB_NAMA_SISWA/
├── index.php                # Landing page (beranda)
├── formulir.php             # Formulir pendaftaran + modal konfirmasi
├── proses_pendaftaran.php   # Proses validasi server + INSERT (POST)
├── hasil.php                # Halaman hasil pendaftaran (dari DB via session)
│
├── config/
│   └── koneksi.php          # Koneksi PDO ke MySQL
│
├── assets/
│   ├── css/
│   │   └── style.css        # Gaya custom (biru tua + putih + aksen biru)
│   ├── js/
│   │   └── script.js        # 5 event wajib + validasi client-side
│   └── images/              # (kosong; hero di root hero.jpg; tanpa Bootstrap/framework CSS)
│
├── database/
│   └── db_ppdb.sql          # Skema database & tabel pendaftaran
│
├── dokumentasi/
│   ├── DOKUMENTASI.md
│   ├── CHECKLIST_UJIAN.md
│   ├── usecase.drawio
│   ├── activity.drawio
│   ├── flowchart.drawio
│   └── screenshot/          # tangkapan layar saat ujian
│
└── tests/
    └── uji_ppdb.php         # Test runner CLI (tanpa framework)
```

## 5. Penjelasan fungsi setiap file
| File | Fungsi |
|------|--------|
| `index.php` | Landing page: navbar, hero, program keahlian (RPL/TKJ), alur pendaftaran, informasi, footer. |
| `formulir.php` | Formulir 9 field dalam 4 grup + Bootstrap modal konfirmasi. |
| `assets/js/script.js` | Validasi client-side + kelima event wajib (onclick, onchange, oninput, onsubmit, onkeyup). |
| `proses_pendaftaran.php` | Terima POST, validasi ulang server-side, cek duplikat NISN, INSERT via PDO prepared statement, redirect PRG ke `hasil.php` via session. |
| `hasil.php` | Tampilkan kartu bukti pendaftaran digital. Data diambil kembali dari database berdasarkan `pendaftaran_id` di session. Semua output pakai `htmlspecialchars()`. |
| `config/koneksi.php` | Koneksi PDO dengan `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, `EMULATE_PREPARES=false`. |
| `database/db_ppdb.sql` | Buat database `db_ppdb` dan tabel `pendaftaran` (InnoDB, utf8mb4). |

## 6. Penjelasan kelima event JavaScript (semua pakai `addEventListener`)
Semua event ada di `assets/js/script.js` dan mudah didemonstrasikan saat presentasi:

1. **onclick** - Tombol "Periksa Data & Konfirmasi" diklik: jalankan validasi seluruh formulir. Jika valid, isi Bootstrap Modal secara dinamis dari nilai input pengguna lalu tampilkan modal. Tombol "Ya, Kirim Pendaftaran" submit form ke PHP.
2. **onchange** - Saat pengguna memilih jurusan RPL atau TKJ di `<select>`, tampilkan informasi singkat jurusan yang dipilih (`info-jurusan`).
3. **oninput** - Saat mengetik nama lengkap, tampilkan jumlah karakter (0 / 100) dan feedback input (`is-valid` / `is-invalid`).
4. **onsubmit** - Sebelum form dikirim ke server, jalankan validasi lengkap. Jika ada field tidak valid, panggil `e.preventDefault()` dan cegah pengiriman.
5. **onkeyup** - Saat mengetik NISN, periksa formatnya secara langsung (`\d{10}`), tampilkan indikator jumlah digit (0 / 10) dan status validasi.

## 7. Penjelasan prepared statement (keamanan SQL)
Seluruh operasi INSERT dan SELECT di `proses_pendaftaran.php` dan `hasil.php` menggunakan PDO prepared statement:
```php
$stmt = $koneksi->prepare('INSERT INTO pendaftaran (...) VALUES (:nama_lengkap, :nisn, ...)');
$stmt->execute([':nama_lengkap' => $nama_lengkap, ...]);
```
Input tidak digabungkan ke dalam string SQL, sehingga terhindar dari SQL Injection. `PDO::ATTR_EMULATE_PREPARES = false` memaksa prepared statement asli di sisi MySQL.

## 8. Cara melakukan pengujian
Jalankan seluruh skenario di `tests/uji_ppdb.php`:
```
php tests/uji_ppdb.php http://localhost/UJIAN_PPDB_NAMA_SISWA
```
Atau uji manual di browser sesuai `CHECKLIST_UJIAN.md` (16 skenario): buka halaman utama, isi formulir, kosongkan nama, NISN kurang/lebih/bukan angka, HP tidak valid, tidak pilih jurusan, pilih RPL/TKJ, tampilkan modal konfirmasi, batal konfirmasi, kirim valid, cek data di MySQL, kirim NISN duplikat, buka halaman hasil.

Semua pengujian server-side telah diverifikasi: **62/62 lulus** dengan test runner ini. Skenario modal (onclick/batal) diverifikasi melalui kode JavaScript + uji manual di browser.
