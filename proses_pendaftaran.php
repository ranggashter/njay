<?php
/**
 * proses_pendaftaran.php
 * Proses simpan pendaftaran (POST -> validasi -> INSERT -> PRG ke hasil.php).
 *
 * Keamanan & integritas:
 *  - Hanya menerima request POST.
 *  - Validasi ulang SELURUH input di server (tidak mempercayai JavaScript).
 *  - Trim data teks.
 *  - NISN tepat 10 digit angka; nomor HP angka; jenis kelamin & jurusan whitelist.
 *  - Tanggal lahir valid dan tidak di masa depan.
 *  - Periksa NISN duplikat + tangkap SQLSTATE duplicate key (23000 / 1062).
 *  - INSERT dengan PDO prepared statement (tanpa menggabungkan string input).
 *  - Data TIDAK disimpan jika validasi gagal.
 *  - Sukses: Post/Redirect/Get ke hasil.php, ID pendaftaran lewat session.
 */

session_start();

require __DIR__ . '/config/koneksi.php';

/* ---------- Hanya menerima request POST ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    renderHalaman('Metode tidak diizinkan', ['Hanya request POST yang diterima.'], 'Kembali ke formulir', 'formulir.php');
    exit;
}

/* ---------- Helper ---------- */
function e(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function renderHalaman(string $judul, array $pesan, string $tombolTeks, string $tombolUrl, string $ekstraKelas = 'alert-danger'): void
{
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($judul) ?> - PPDB Online SMK PGRI 2 PONOROGO</title>
        <link rel="stylesheet" href="assets/css/style.css">
    </head>
    <body>
    <main id="main" class="section"><div class="container" style="max-width: 640px;">
        <div class="card">
            <h1 class="h4"><?= e($judul) ?></h1>
            <div class="alert <?= e($ekstraKelas) ?>" role="alert">
                <ul style="margin:0; padding-left:1.1rem;">
                    <?php foreach ($pesan as $p) { echo '<li>' . e((string)$p) . '</li>'; } ?>
                </ul>
            </div>
            <a class="btn btn-primary" href="<?= e($tombolUrl) ?>"><?= e($tombolTeks) ?></a>
        </div>
    </div></main>
    </body>
    </html>
    <?php
}

function tanggalLahirValid(string $t): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $t);
    if ($d === false) { return false; }
    $errs = DateTime::getLastErrors();
    if ($errs !== false && ($errs['warning_count'] > 0 || $errs['error_count'] > 0)) { return false; }
    if ($d->format('Y-m-d') !== $t) { return false; }
    if (!checkdate((int)$d->format('m'), (int)$d->format('d'), (int)$d->format('Y'))) { return false; }
    return $t <= date('Y-m-d');   // tidak boleh di masa depan
}

/* ---------- Ambil & bersihkan input ---------- */
$nama_lengkap = trim((string)($_POST['nama_lengkap'] ?? ''));
$nisn         = trim((string)($_POST['nisn'] ?? ''));
$tempat_lahir = trim((string)($_POST['tempat_lahir'] ?? ''));
$tanggal_lahir = trim((string)($_POST['tanggal_lahir'] ?? ''));
$jenis_kelamin = trim((string)($_POST['jenis_kelamin'] ?? ''));
$alamat       = trim((string)($_POST['alamat'] ?? ''));
$asal_sekolah = trim((string)($_POST['asal_sekolah'] ?? ''));
$no_hp        = trim((string)($_POST['no_hp'] ?? ''));
$jurusan      = trim((string)($_POST['jurusan'] ?? ''));

/* ---------- Validasi server-side ---------- */
$errors = [];

if ($nama_lengkap === '') { $errors[] = 'Nama lengkap wajib diisi.'; }
elseif (mb_strlen($nama_lengkap) > 100) { $errors[] = 'Nama lengkap maksimal 100 karakter.'; }

if ($nisn === '') { $errors[] = 'NISN wajib diisi.'; }
elseif (!preg_match('/^[0-9]{10}$/', $nisn)) { $errors[] = 'NISN harus tepat 10 digit angka.'; }

if ($tempat_lahir === '') { $errors[] = 'Tempat lahir wajib diisi.'; }
elseif (mb_strlen($tempat_lahir) > 50) { $errors[] = 'Tempat lahir maksimal 50 karakter.'; }

if ($tanggal_lahir === '') { $errors[] = 'Tanggal lahir wajib diisi.'; }
elseif (!tanggalLahirValid($tanggal_lahir)) { $errors[] = 'Tanggal lahir tidak valid atau di masa depan.'; }

if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) { $errors[] = 'Jenis kelamin wajib dipilih.'; }

if ($alamat === '') { $errors[] = 'Alamat wajib diisi.'; }

if ($asal_sekolah === '') { $errors[] = 'Asal sekolah wajib diisi.'; }
elseif (mb_strlen($asal_sekolah) > 100) { $errors[] = 'Asal sekolah maksimal 100 karakter.'; }

if ($no_hp === '') { $errors[] = 'Nomor HP wajib diisi.'; }
elseif (!preg_match('/^[0-9]{10,15}$/', $no_hp)) { $errors[] = 'Nomor HP hanya angka, panjang 10 sampai 15 digit.'; }

/* 9 kompetensi keahlian resmi SMK PGRI 2 Ponorogo + backward compat nilai lama RPL/TKJ */
$jurusanValid = [
    'Teknik Pemesinan',
    'Teknik Kendaraan Ringan',
    'Teknik Alat Berat',
    'Teknik dan Bisnis Sepeda Motor',
    'Teknik Komputer dan Jaringan',
    'Rekayasa Perangkat Lunak',
    'Desain Komunikasi Visual',
    'Teknik Perbaikan Body Otomotif',
    'Teknik Pengelasan',
    'RPL', // legacy
    'TKJ', // legacy
];
if (!in_array($jurusan, $jurusanValid, true)) { $errors[] = 'Jurusan tidak valid. Pilih salah satu kompetensi keahlian sekolah.'; }

if (!empty($errors)) {
    // Tidak menyimpan data apa pun jika validasi gagal.
    http_response_code(422);
    renderHalaman('Data tidak valid', $errors, 'Kembali ke formulir', 'formulir.php');
    exit;
}

/* ---------- Periksa NISN duplikat ---------- */
$cek = $koneksi->prepare('SELECT id FROM pendaftaran WHERE nisn = :nisn LIMIT 1');
$cek->execute([':nisn' => $nisn]);
if ($cek->fetch() !== false) {
    renderHalaman(
        'NISN sudah digunakan',
        ['NISN ' . $nisn . ' sudah terdaftar. Setiap calon siswa hanya boleh mendaftar sekali dengan NISN yang sama.'],
        'Kembali ke formulir',
        'formulir.php',
        'alert-warning'
    );
    exit;
}

/* ---------- INSERT dengan PDO prepared statement ---------- */
$sql = 'INSERT INTO pendaftaran
            (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan)
         VALUES
            (:nama_lengkap, :nisn, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :alamat, :asal_sekolah, :no_hp, :jurusan)';

try {
    $stmt = $koneksi->prepare($sql);
    $stmt->execute([
        ':nama_lengkap' => $nama_lengkap,
        ':nisn'         => $nisn,
        ':tempat_lahir' => $tempat_lahir,
        ':tanggal_lahir' => $tanggal_lahir,
        ':jenis_kelamin' => $jenis_kelamin,
        ':alamat'       => $alamat,
        ':asal_sekolah' => $asal_sekolah,
        ':no_hp'        => $no_hp,
        ':jurusan'      => $jurusan,
    ]);
} catch (PDOException $e) {
    // SQLSTATE duplicate key: 23000, driver code 1062 (NISN UNIQUE)
    if ($e->getCode() === '23000' && isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
        renderHalaman(
            'NISN sudah digunakan',
            ['NISN ' . $nisn . ' sudah terdaftar. Setiap calon siswa hanya boleh mendaftar sekali dengan NISN yang sama.'],
            'Kembali ke formulir',
            'formulir.php',
            'alert-warning'
        );
        exit;
    }
    // Pesan aman, tidak membocorkan detail SQL/database.
    renderHalaman('Gagal menyimpan data', ['Terjadi kesalahan saat menyimpan. Silakan coba lagi.'], 'Kembali ke formulir', 'formulir.php');
    exit;
}

/* ---------- Sukses: Post/Redirect/Get ---------- */
$_SESSION['pendaftaran_id'] = (int)$koneksi->lastInsertId();
header('Location: hasil.php');
exit;
