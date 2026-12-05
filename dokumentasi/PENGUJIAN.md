# Laporan Pengujian

Pengujian otomatis dijalankan melalui `tests/uji_ppdb.php` di lingkungan XAMPP: **62 lulus, 0 gagal**. Pengujian visual interaktif modal tetap perlu ditandai manual saat presentasi.

| No | Skenario | Status |
|---|---|---|
| 1 | Membuka halaman utama | Lulus melalui HTTP `200` |
| 2 | Mengisi formulir lengkap | Siap diuji manual |
| 3 | Mengosongkan nama | Siap diuji oleh validasi client/server |
| 4 | NISN kurang dari 10 digit | Siap diuji oleh validasi client/server |
| 5 | NISN lebih dari 10 digit | Dibatasi `maxlength=10` dan divalidasi |
| 6 | NISN bukan angka | Diverifikasi dengan regex |
| 7 | Nomor HP tidak valid | Diverifikasi regex dan panjang 10-15 |
| 8 | Tidak memilih jurusan | Diverifikasi whitelist RPL/TKJ |
| 9 | Memilih RPL | Ditangani `onchange` |
| 10 | Memilih TKJ | Ditangani `onchange` |
| 11 | Menampilkan modal | Ditangani event `onclick` |
| 12 | Membatalkan modal | Data Bootstrap Modal tidak mengubah input |
| 13 | Mengirim data valid | Lulus pemeriksaan HTTP, menerima redirect `302` ke `hasil.php` |
| 14 | Pemeriksaan MySQL | Tabel berhasil dibuat dengan InnoDB dan utf8mb4 |
| 15 | Mengirim NISN duplikat | Cek database dan SQLSTATE duplicate tersedia |
| 16 | Membuka halaman hasil | Sesi valid dan sesi tidak valid ditangani |

Data pengujian telah dibersihkan dari database setelah pengujian.
