<?php
/**
 * hasil.php - Halaman hasil pendaftaran (kartu bukti pendaftaran digital).
 * Data diambil KEMBALI dari database berdasarkan ID di session, bukan input sebelumnya.
 * Jika tidak ada sesi valid, pesan + arahkan ke halaman utama.
 * SELURUH output dilindungi htmlspecialchars(). CSS global murni (tidak ada Bootstrap).
 */
session_start();

function h(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$id = $_SESSION['pendaftaran_id'] ?? null;
$data = null;
if ($id !== null && ctype_digit((string)$id) && (int)$id > 0) {
    require __DIR__ . '/config/koneksi.php';
    $stmt = $koneksi->prepare('SELECT * FROM pendaftaran WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => (int)$id]);
    $data = $stmt->fetch();
}
$sesiValid = $data !== false && $data !== null;

if (!$sesiValid) {
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tidak ada data pendaftaran - PPDB Online SMK PGRI 2 PONOROGO</title>
    <meta http-equiv="refresh" content="3;url=index.php">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<main id="main" class="section"><div class="container" style="max-width:640px;">
    <div class="card" style="text-align:center;">
        <h1 class="h4">Tidak ada data pendaftaran</h1>
        <p class="muted">Anda membuka halaman hasil tanpa sesi pendaftaran yang valid.</p>
        <p>Anda akan diarahkan ke halaman utama. <a class="btn btn-primary" href="index.php">Ke halaman utama</a></p>
    </div>
</div></main>
</body></html>
    <?php
    exit;
}

$tanggalDaftar = '';
if (!empty($data['tanggal_daftar'])) {
    $ts = strtotime((string)$data['tanggal_daftar']);
    $tanggalDaftar = $ts ? date('d F Y H:i', $ts) : (string)$data['tanggal_daftar'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Berhasil - PPDB Online SMK PGRI 2 PONOROGO</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>
<header class="site-header">
    <nav class="container nav" aria-label="Navigasi utama">
        <a class="brand" href="index.php">
            <span class="brand-mark" aria-hidden="true">SP</span>
            <span class="brand-name">SMK PGRI 2 PONOROGO<small>PPDB Online</small></span>
        </a>
    </nav>
</header>

<main id="main" class="section">
    <div class="container">
        <div class="alert alert-success" role="alert"><strong>Pendaftaran berhasil.</strong> Data Anda telah disimpan.</div>
        <div class="card result-card">
            <div class="result-icon" aria-hidden="true">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <h1 class="h3">Pendaftaran Berhasil</h1>
            <p class="muted">Selamat, <strong><?= h((string)$data['nama_lengkap']) ?></strong>. Data pendaftaran Anda telah tersimpan ke database.</p>
            <div class="receipt result-table">
                <div class="summary-row"><span class="summary-label">Nama lengkap</span><span class="summary-value"><?= h((string)$data['nama_lengkap']) ?></span></div>
                <div class="summary-row"><span class="summary-label">NISN</span><span class="summary-value"><?= h((string)$data['nisn']) ?></span></div>
                <div class="summary-row"><span class="summary-label">Pilihan jurusan</span><span class="summary-value"><?= h((string)$data['jurusan']) ?></span></div>
                <div class="summary-row"><span class="summary-label">Tanggal pendaftaran</span><span class="summary-value"><?= h($tanggalDaftar) ?></span></div>
            </div>
            <p class="muted small" style="margin-top: var(--space-3);">Keterangan: data telah tersimpan ke database <code>db_ppdb</code>.</p>
            <div class="btn-row" style="justify-content:center;">
                <a class="btn btn-secondary" href="index.php">Kembali ke beranda</a>
                <a class="btn btn-primary" href="formulir.php">Daftar lagi</a>
            </div>
        </div>
    </div>
</main>

<footer class="site-footer">
    <div class="container">
        <strong>SMK PGRI 2 PONOROGO</strong>. Sekolah Industri Berbasis Pondok Pesantren. Terbukti Lebih Maju.
        <br>PPDB Online. Jl. Soekarno Hatta, Kertosari, Babadan, Ponorogo 63491 &middot; (0352) 461821
    </div>
</footer>
</body></html>
