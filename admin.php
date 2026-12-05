<?php
/**
 * admin.php - Dashboard admin (read-only): daftar pendaftar, total, filter, ekspor CSV.
 * Butuh sesi admin; CSRF untuk logout. Output htmlspecialchars. Prepared statements.
 */
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/config/admin_auth.php';

adminRequireLogin();

/* ---- Logout (POST + CSRF) ---- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'logout') {
    if (!adminCsrfCheck((string)($_POST['csrf'] ?? ''))) {
        http_response_code(400);
        die('CSRF token tidak valid.');
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
    header('Location: admin_login.php');
    exit;
}

/* ---- Ekspor CSV (GET, butuh sesi admin) ---- */
if (($_GET['export'] ?? '') === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pendaftaran.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['id','nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan','tanggal_daftar']);
    $rows = $koneksi->query('SELECT * FROM pendaftaran ORDER BY id DESC')->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, [
            $r['id'], $r['nama_lengkap'], $r['nisn'], $r['tempat_lahir'], $r['tanggal_lahir'],
            $r['jenis_kelamin'], $r['alamat'], $r['asal_sekolah'], $r['no_hp'], $r['jurusan'], $r['tanggal_daftar'],
        ]);
    }
    fclose($out);
    exit;
}

/* ---- Filter pencarian (prepared) ---- */
$q = trim((string)($_GET['q'] ?? ''));
if ($q !== '') {
    $like = '%' . str_replace(['\\','%','_'], ['\\\\','\\%','\\_'], $q) . '%';
    $stmt = $koneksi->prepare(
        'SELECT * FROM pendaftaran
         WHERE nama_lengkap LIKE :q OR nisn LIKE :q OR asal_sekolah LIKE :q OR jurusan LIKE :q OR no_hp LIKE :q
         ORDER BY id DESC'
    );
    $stmt->execute([':q' => $like]);
    $pendaftar = $stmt->fetchAll();
} else {
    $pendaftar = $koneksi->query('SELECT * FROM pendaftaran ORDER BY id DESC')->fetchAll();
}

/* ---- Statistik ringkas (real, dari DB) ---- */
$total = (int)$koneksi->query('SELECT COUNT(*) FROM pendaftaran')->fetchColumn();
$perJurusan = $koneksi->query('SELECT jurusan, COUNT(*) AS n FROM pendaftaran GROUP BY jurusan ORDER BY n DESC')->fetchAll();
$hariIni = (int)$koneksi->query("SELECT COUNT(*) FROM pendaftaran WHERE DATE(tanggal_daftar) = CURDATE()")->fetchColumn();

$csrf = adminCsrfToken();
$h = 'adminH';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Pendaftar PPDB SMK PGRI 2 PONOROGO</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="admin-body">
<header class="admin-nav">
    <div class="container" style="max-width: 100%; display: flex; align-items: center; justify-content: space-between; gap: var(--space-3); min-height: var(--nav-height); flex-wrap: wrap;">
        <span style="color:#fff; font-weight:700;">Admin PPDB <small style="display:block; font-weight:400; color:#C7D2E5;">SMK PGRI 2 Ponorogo</small></span>
        <div style="display:flex; align-items:center; gap: var(--space-3);">
            <span class="small" style="color:#C7D2E5;">Masuk sebagai <strong class="text-white"><?= adminH($_SESSION['admin_user']) ?></strong></span>
            <form method="post" action="admin.php" style="margin:0;">
                <input type="hidden" name="csrf" value="<?= adminH($csrf) ?>">
                <input type="hidden" name="action" value="logout">
                <button type="submit" class="btn btn-light btn-sm">Keluar</button>
            </form>
        </div>
    </div>
</header>

<main class="container section" style="max-width:100%;">
    <h1 class="h4" style="margin-bottom: var(--space-4);">Daftar Pendaftar</h1>

    <!-- Statistik real dari database (anti-slop: tidak ada angka karangan) -->
    <div class="grid admin-stats" style="margin-bottom: var(--space-4);">
        <div class="card"><div class="muted small">Total pendaftar</div><div class="h4" style="margin:0;"><?= $total ?></div></div>
        <div class="card"><div class="muted small">Hari ini</div><div class="h4" style="margin:0;"><?= $hariIni ?></div></div>
        <div class="card"><div class="muted small">Jurusan terbanyak</div><div class="h4" style="margin:0;"><?= isset($perJurusan[0]) ? adminH((string)$perJurusan[0]['jurusan']) : '-' ?></div></div>
        <div class="card"><div class="muted small">Jumlah jurusan dipilih</div><div class="h4" style="margin:0;"><?= count($perJurusan) ?></div></div>
    </div>

    <div class="btn-row" style="margin-bottom: var(--space-4);">
        <a class="btn btn-secondary btn-sm" href="admin.php?export=csv">Ekspor CSV</a>
        <form style="display:flex; gap: var(--space-2); flex-wrap: wrap; margin:0;" method="get" action="admin.php">
            <label class="visually-hidden" for="q">Cari</label>
            <input type="search" class="form-control btn-sm" id="q" name="q" value="<?= adminH($q) ?>" placeholder="Cari nama / NISN / sekolah / jurusan" style="width:auto;">
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            <?php if ($q !== ''): ?><a class="btn btn-secondary btn-sm" href="admin.php">Reset</a><?php endif; ?>
        </form>
    </div>

    <?php if ($pendaftar === []): ?>
        <!-- R-27 empty state -->
        <div class="card" style="text-align:center; color: var(--color-muted);">Tidak ada pendaftar<?= $q !== '' ? ' yang cocok dengan pencarian' : '' ?>.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table class="table admin-table">
                <caption class="visually-hidden">Daftar pendaftar PPDB</caption>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama</th>
                        <th scope="col">NISN</th>
                        <th scope="col">Jurusan</th>
                        <th scope="col">JK</th>
                        <th scope="col">Asal sekolah</th>
                        <th scope="col">No HP</th>
                        <th scope="col">Tanggal daftar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendaftar as $p): ?>
                        <tr>
                            <td><?= adminH((string)$p['id']) ?></td>
                            <td><?= adminH((string)$p['nama_lengkap']) ?></td>
                            <td><?= adminH((string)$p['nisn']) ?></td>
                            <td><?= adminH((string)$p['jurusan']) ?></td>
                            <td><?= adminH((string)$p['jenis_kelamin']) ?></td>
                            <td><?= adminH((string)$p['asal_sekolah']) ?></td>
                            <td><?= adminH((string)$p['no_hp']) ?></td>
                            <td><?= adminH((string)$p['tanggal_daftar']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <p style="margin-top: var(--space-4);"><a href="index.php">Kembali ke landing</a></p>
</main>
</body>
</html>
