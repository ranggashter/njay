<?php
/**
 * config/koneksi.php
 * Koneksi database MySQL menggunakan PDO.
 *
 * Konfigurasi lokal XAMPP (sesuai jobsheet):
 *   Host     : localhost
 *   Database : db_ppdb
 *   Username : root
 *   Password : (kosong secara default)
 */

$host   = 'localhost';
$dbname = 'db_ppdb';
$user   = 'root';
$pass   = '';

try {
    $koneksi = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // lempar PDOException saat error SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // hasil query sebagai array asosiatif
            PDO::ATTR_EMULATE_PREPARES   => false,                  // prepared statement asli di MySQL
        ]
    );
} catch (PDOException $e) {
    // Pesan aman untuk pengguna, tidak membocorkan detail server/akun database.
    http_response_code(500);
    die('Koneksi database gagal. Pastikan MySQL di XAMPP sudah dijalankan dan database db_ppdb sudah dibuat.');
}
