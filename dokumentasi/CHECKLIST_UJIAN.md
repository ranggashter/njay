# CHECKLIST_UJIAN â€” PPDB Online SMK PGRI 2 PONOROGO

Isikan status `[x]` untuk implementasi selesai atau `[ ]` jika belum untuk setiap indikator jobsheet.

## A. Teknologi & batasan
- [x] PHP Native (tanpa Laravel / CodeIgniter / framework PHP lain)
- [x] MySQL / MariaDB
- [x] PDO dengan prepared statement
- [x] HTML5 + CSS3 + Bootstrap 5 + JavaScript Vanilla
- [x] Bootstrap Modal dan Bootstrap Alert digunakan
- [x] Berjalan di XAMPP (Apache + MySQL)
- [x] Tidak ada React / Vue / Node.js backend
- [x] Database selain MySQL tidak digunakan

## B. Identitas aplikasi
- [x] Nama sekolah: SMK PGRI 2 PONOROGO
- [x] Nama aplikasi: PPDB Online
- [x] Tagline: Langkah Awal Menuju Masa Depan
- [x] Pilihan jurusan: RPL dan TKJ
- [x] Tidak mengarang info resmi sekolah (alamat, telepon, biaya, jadwal, tanggal)

## C. Halaman utama (index.php)
- [x] Navbar: logo/inisial, nama sekolah, Beranda, Program Keahlian, Informasi, Daftar
- [x] Hero: judul PPDB Online, deskripsi, tombol DAFTAR SEKARANG, visual pendidikan
- [x] Program keahlian: RPL dan TKJ dengan penjelasan singkat
- [x] Alur pendaftaran: 4 langkah (Isi formulir, Periksa data, Konfirmasi, Selesai)
- [x] Footer: identitas sekolah + nama aplikasi
- [x] Responsif desktop & smartphone

## D. Halaman formulir (formulir.php)
- [x] 9 field: Nama lengkap, NISN, Tempat lahir, Tanggal lahir, Jenis kelamin, Alamat, Asal sekolah, Nomor HP, Pilihan jurusan
- [x] Aturan field sesuai spesifikasi (max karakter, NISN 10 digit VARCHAR, HP angka max 15, dll.)
- [x] Label jelas + placeholder
- [x] Validasi visual Bootstrap (is-invalid / is-valid)
- [x] 4 grup: Identitas calon siswa, Informasi kelahiran, Informasi sekolah, Kontak dan pilihan jurusan

## E. Validasi JavaScript
- [x] Semua field wajib terisi
- [x] NISN tepat 10 digit
- [x] Nomor HP hanya angka, max 15 digit, panjang wajar
- [x] Jenis kelamin dipilih
- [x] Jurusan dipilih
- [x] Tanggal lahir valid dan tidak di masa depan
- [x] `setCustomValidity()`, `is-invalid`/`is-valid`, pesan mudah dipahami
- [x] `addEventListener()` digunakan
- [x] Feedback langsung saat mengetik

## F. Lima event wajib (semua dengan addEventListener)
- [x] **A. onclick**: tombol periksa/konfirmasi -> validasi + tampilkan modal ringkasan
- [x] **B. onchange**: pilih jurusan RPL/TKJ -> tampilkan info jurusan
- [x] **C. oninput**: ketik nama -> jumlah karakter + feedback
- [x] **D. onsubmit**: sebelum kirim -> validasi lengkap, cegah kirim jika invalid
- [x] **E. onkeyup**: ketik NISN -> cek format + indikator digit + status validasi

## G. Modal konfirmasi (Bootstrap 5)
- [x] Validasi seluruh formulir sebelum modal ditampilkan
- [x] Jika invalid: pesan kesalahan
- [x] Jika valid: modal berisi Nama, NISN, Tempat lahir, Tanggal lahir, Jenis kelamin, Alamat, Asal sekolah, Nomor HP, Jurusan
- [x] Tombol Kembali perbaiki data (tidak menghapus isian formulir)
- [x] Tombol Ya, Kirim Pendaftaran -> kirim ke PHP
- [x] Data modal berasal dari input pengguna secara dinamis

## H. Database MySQL
- [x] Database: `db_ppdb`
- [x] Tabel: `pendaftaran` sesuai struktur jobsheet (id, nama_lengkap, nisn UNIQUE, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar)
- [x] File: `database/db_ppdb.sql`
- [x] Engine InnoDB, charset utf8mb4

## I. Koneksi database
- [x] File: `config/koneksi.php`
- [x] PDO, host localhost, db db_ppdb, user root, password kosong
- [x] `ERRMODE_EXCEPTION`, `ATTR_DEFAULT_FETCH_MODE`, `ATTR_EMULATE_PREPARES=false`
- [x] Pesan kesalahan koneksi aman & mudah dipahami

## J. Proses pendaftaran
- [x] Hanya menerima request POST
- [x] Validasi ulang seluruh input di server
- [x] Trim data teks
- [x] NISN tepat 10 digit angka
- [x] Nomor HP divalidasi
- [x] Jenis kelamin divalidasi
- [x] Jurusan hanya RPL atau TKJ
- [x] Tanggal lahir divalidasi
- [x] Cek NISN duplikat
- [x] PDO prepared statement untuk INSERT
- [x] Tangani SQLSTATE duplicate key (23000 / 1062)
- [x] Tidak mempercayai validasi JavaScript saja
- [x] Tidak menyimpan data jika validasi gagal
- [x] Berhasil -> redirect ke `hasil.php` (Post/Redirect/Get), session bawa ID
- [x] Tidak mengirim data sensitif via URL
- [x] NISN duplikat -> pesan + tombol kembali ke formulir

## K. Halaman hasil (hasil.php)
- [x] Ikon/status berhasil
- [x] Pesan pendaftaran berhasil
- [x] Nama lengkap, NISN, pilihan jurusan, tanggal pendaftaran
- [x] Keterangan data tersimpan ke database
- [x] Desain kartu bukti pendaftaran digital
- [x] Data diambil kembali dari database berdasarkan ID di session
- [x] Tanpa sesi valid -> pesan + arahkan ke halaman utama
- [x] Semua output pakai `htmlspecialchars()`

## L. Struktur folder
- [x] index.php, formulir.php, proses_pendaftaran.php, hasil.php
- [x] config/koneksi.php
- [x] assets/css/style.css, assets/js/script.js, assets/images/
- [x] database/db_ppdb.sql
- [x] dokumentasi/usecase.(drawio|png), activity.(drawio|png), flowchart.(drawio|png), screenshot/

## M. UML & Flowchart
- [x] Use Case Diagram: aktor Calon Siswa, 7 use case sesuai implementasi
- [x] Activity Diagram: alur buka halaman utama -> daftar -> isi formulir -> validasi -> keputusan -> konfirmasi -> setuju/batal -> simpan -> hasil
- [x] Flowchart: Terminator, Process, Input/Output, Decision, Flowline; alur validasi & keputusan penyimpanan
- [x] Format .drawio (editable) + hasil ekspor PNG
- [x] Diagram sesuai alur kode sebenarnya

## N. Pengujian (16 skenario)
- [x] 1 Membuka halaman utama
- [x] 2 Mengisi formulir lengkap
- [x] 3 Mengosongkan nama
- [x] 4 NISN kurang dari 10 digit
- [x] 5 NISN lebih dari 10 digit
- [x] 6 NISN bukan angka
- [x] 7 Nomor HP tidak valid
- [x] 8 Tidak memilih jurusan
- [x] 9 Pilih jurusan RPL
- [x] 10 Pilih jurusan TKJ
- [x] 11 Tampilkan modal konfirmasi
- [x] 12 Batal konfirmasi
- [x] 13 Kirim data valid
- [x] 14 Memeriksa data di MySQL
- [x] 15 Kirim NISN duplikat
- [x] 16 Buka halaman hasil

## O. Standar kualitas
- [x] Semua fitur wajib berjalan
- [x] Database benar-benar menyimpan data
- [x] Kelima event JavaScript dapat didemonstrasikan
- [x] Modal konfirmasi berfungsi
- [x] Validasi client-side dan server-side berjalan
- [x] Tidak ada error PHP atau JavaScript
- [x] UI profesional dan responsif
- [x] UML dan flowchart sesuai implementasi
- [x] Tidak ada tombol dekoratif tanpa fungsi
- [x] Tidak ada data dummy sebagai pengganti database
- [x] Tidak ada query SQL dengan penggabungan string input
- [x] Tidak ada framework terlarang
- [x] Tidak ada informasi sekolah yang diarang
- [x] Kode sederhana, rapi, mudah dipahami siswa SMK XII RPL


## Catatan status
- [x] = sudah diimplementasikan.
- Server-side & database: 62/62 lulus via `php tests/uji_ppdb.php`.
- Sintaks: `php -l` semua file PHP bersih; `node --check assets/js/script.js` bersih.
- Skenario klien (modal konfirmasi #11/#12, kelima event JS, responsif mobile) diimplementasikan dengan `addEventListener` + Bootstrap dan diverifikasi melalui pemeriksaan kode; untuk bukti lengkap, uji manual di browser + simpan tangkapan layar di `dokumentasi/screenshot/`. Skenario ini TIDAK di-claim lulus otomatis karena tidak menjalankan browser headless.
- Diagram (.drawio + PNG) sesuai alur kode sebenarnya.

