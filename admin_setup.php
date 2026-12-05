<?php
/**
 * admin_setup.php - CLI only. Buat / reset admin user.
 *   php admin_setup.php <username> <password>
 * Password di-hash dengan password_hash(); tidak disimpan plaintext.
 * Tidak bisa diakses lewat web.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    die('CLI only');
}

if ($argc < 3) {
    fwrite(STDERR, "Usage: php admin_setup.php <username> <password>\n");
    exit(1);
}

$username = trim((string)$argv[1]);
$password = (string)$argv[2];

if ($username === '' || strlen($password) < 8) {
    fwrite(STDERR, "Username tidak boleh kosong; password minimal 8 karakter.\n");
    exit(1);
}

require __DIR__ . '/config/koneksi.php';

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $koneksi->prepare(
    'INSERT INTO admin_users (username, password_hash) VALUES (:u, :h)
     ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)'
);
$stmt->execute([':u' => $username, ':h' => $hash]);

echo "Admin '" . $username . "' disimpan (password di-hash).\n";
