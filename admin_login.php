<?php
/**
 * admin_login.php - Login admin (session). Password diverifikasi dengan password_verify.
 * CSRF token, POST only. Pesan error umum. CSS global murni (tidak ada Bootstrap).
 */
session_start();
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/admin_auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string)($_POST['csrf'] ?? '');
    if (!adminCsrfCheck($token)) {
        $error = 'Sesi kadaluarsa, muat ulang halaman.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');

        $stmt = $koneksi->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = :u LIMIT 1');
        $stmt->execute([':u' => $username]);
        $row = $stmt->fetch();

        if ($row !== false && password_verify($password, (string)$row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$row['id'];
            $_SESSION['admin_user'] = (string)$row['username'];
            unset($_SESSION['admin_csrf']);
            header('Location: admin.php');
            exit;
        }
        $error = 'Username atau password salah.';
    }
}

$csrf = adminCsrfToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - PPDB Online SMK PGRI 2 PONOROGO</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-body">
<main id="main" class="section" style="max-width:420px;">
    <div class="container">
        <h1 class="section-title h4">Login Admin</h1>
        <p class="muted">PPDB Online SMK PGRI 2 Ponorogo. Halaman ini hanya untuk admin.</p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= adminH($error) ?></div>
        <?php endif; ?>
        <form method="post" action="admin_login.php" class="card" novalidate>
            <input type="hidden" name="csrf" value="<?= adminH($csrf) ?>">
            <div class="form-row">
                <label class="form-label" for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" autocomplete="username" required>
            </div>
            <div class="form-row">
                <label class="form-label" for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Masuk</button>
        </form>
        <p style="margin-top: var(--space-3);"><a href="index.php">Kembali ke landing</a></p>
    </div>
</main>
<script src="assets/js/site.js" defer></script>
</body>
</html>
