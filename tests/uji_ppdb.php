<?php
/**
 * tests/uji_ppdb.php
 * Test runner CLI sederhana (tanpa framework) untuk skenario pengujian jobsheet.
 *
 * Syarat: aplikasi dijalankan (XAMPP Apache + MySQL, atau php -S) dan DB db_ppdb ada.
 * Jalankan:
 *   php tests/uji_ppdb.php
 *   php tests/uji_ppdb.php http://127.0.0.1/TUGAS_PAK_IBNU/ppdb
 *
 * Catatan jujur: skenario modal konfirmasi (muncul/batal) bersifat klien (JavaScript)
 * dan diverifikasi lewat kode + uji manual di browser, bukan oleh script ini.
 */

$base = rtrim($argv[1] ?? 'http://127.0.0.1/TUGAS_PAK_IBNU/ppdb', '/');

$koneksi = new PDO('mysql:host=localhost;dbname=db_ppdb;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);

$lulus = 0; $gagal = 0;
function cek(string $nama, bool $kondisi, string $detail = ''): void {
    global $lulus, $gagal;
    if ($kondisi) { $lulus++; echo "  [OK] $nama\n"; }
    else { $gagal++; echo "  [GAGAL] $nama" . ($detail ? " -> $detail" : '') . "\n"; }
}

/** Kirim request HTTP. Return [kode, body, header, cookieJarPath]. */
function http(string $method, string $url, array $post = [], string $jar = ''): array {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_FOLLOWLOCATION => false,
    ]);
    if ($jar !== '') { curl_setopt($ch, CURLOPT_COOKIEJAR, $jar); curl_setopt($ch, CURLOPT_COOKIEFILE, $jar); }
    if ($method === 'POST') { curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post)); }
    $resp = curl_exec($ch);
    $kode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $header = substr((string)$resp, 0, $headerSize);
    $body = substr((string)$resp, $headerSize);
    curl_close($ch);
    return [$kode, $body, $header];
}

function jumlahPendaftaran(PDO $db): int {
    return (int)$db->query('SELECT COUNT(*) FROM pendaftaran')->fetchColumn();
}

$jar = tempnam(sys_get_temp_dir(), 'ppdb_');
$dataValid = [
    'nama_lengkap' => 'Budi Santoso',
    'nisn' => '9988776655',
    'tempat_lahir' => 'Ponorogo',
    'tanggal_lahir' => '2008-05-17',
    'jenis_kelamin' => 'Laki-laki',
    'alamat' => 'Jl. Merdeka No. 1 Ponorogo',
    'asal_sekolah' => 'SMP Negeri 1 Ponorogo',
    'no_hp' => '081234567890',
    'jurusan' => 'RPL',
];

echo "== Skenario 1: Membuka halaman utama ==\n";
[$kode, $body] = http('GET', "$base/index.php");
cek('HTTP 200', $kode === 200, "kode=$kode");
cek('Nama sekolah', strpos($body, 'SMK PGRI 2 PONOROGO') !== false);
cek('Nama aplikasi PPDB Online', strpos($body, 'PPDB Online') !== false);
cek('Tagline sekolah', strpos($body, 'Terbukti Lebih Maju') !== false);
cek('Jurusan RPL', strpos($body, 'RPL') !== false && strpos($body, 'Rekayasa Perangkat Lunak') !== false);
cek('Jurusan TKJ', strpos($body, 'TKJ') !== false && strpos($body, 'Teknik Komputer dan Jaringan') !== false);
cek('Tombol Daftar Peserta Didik Baru', strpos($body, 'Daftar Peserta Didik Baru') !== false);
cek('NPSN resmi sekolah', strpos($body, '20510106') !== false);

echo "== Skenario 2: Halaman formulir ==\n";
[$kode, $body] = http('GET', "$base/formulir.php");
cek('HTTP 200', $kode === 200, "kode=$kode");
foreach (['nama_lengkap','nisn','tempat_lahir','tanggal_lahir','jenis_kelamin','alamat','asal_sekolah','no_hp','jurusan'] as $f) {
    cek("field $f ada", strpos($body, 'name="' . $f . '"') !== false);
}
foreach (['Identitas calon siswa','Informasi kelahiran','Informasi sekolah','Kontak dan pilihan jurusan'] as $g) {
    cek("grup '$g'", strpos($body, $g) !== false);
}
cek('Modal konfirmasi ada', strpos($body, 'modalKonfirmasi') !== false);
cek('Tombol Kembali perbaiki data', strpos($body, 'Kembali perbaiki data') !== false);
cek('Tombol Ya, Kirim Pendaftaran', strpos($body, 'Ya, Kirim Pendaftaran') !== false);

$awal = jumlahPendaftaran($koneksi);

echo "== Skenario 3: Mengosongkan nama ==\n";
$post = $dataValid; $post['nama_lengkap'] = ''; $post['nisn'] = '1111111111';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan error', strpos($body, 'wajib diisi') !== false);

echo "== Skenario 4: NISN kurang dari 10 digit ==\n";
$post = $dataValid; $post['nisn'] = '12345';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan NISN 10 digit', strpos($body, '10 digit') !== false);

echo "== Skenario 5: NISN lebih dari 10 digit ==\n";
$post = $dataValid; $post['nisn'] = '12345678901';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan NISN 10 digit', strpos($body, '10 digit') !== false);

echo "== Skenario 6: NISN bukan angka ==\n";
$post = $dataValid; $post['nisn'] = 'ABCD123456';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan NISN angka', strpos($body, '10 digit angka') !== false);

echo "== Skenario 7: Nomor HP tidak valid ==\n";
$post = $dataValid; $post['nisn'] = '1111111111'; $post['no_hp'] = '0812abc';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
$post['no_hp'] = '123';
[$kode2, $body2] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan (pendek)', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan Nomor HP', strpos($body, 'Nomor HP') !== false);

echo "== Skenario 8: Tidak memilih jurusan ==\n";
$post = $dataValid; $post['nisn'] = '1111111111'; $post['jurusan'] = '';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan jurusan', strpos($body, 'Jurusan') !== false);
$post['jurusan'] = 'XX';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Jurusan invalid ditolak', jumlahPendaftaran($koneksi) === $awal);

echo "== Skenario 9b: kompetensi keahlian baru (9 jurusan) ==\n";
$post = $dataValid; $post['nisn'] = '9988776600'; $post['nama_lengkap'] = 'Tes Jurusan'; $post['jurusan'] = 'Teknik Pemesinan';
[$kode, $body, $header] = http('POST', "$base/proses_pendaftaran.php", $post, tempnam(sys_get_temp_dir(), 'ppdb_'));
cek('Sukses jurusan Teknik Pemesinan', $kode === 302, "kode=$kode");
$row = $koneksi->query("SELECT jurusan FROM pendaftaran WHERE nisn='9988776600'")->fetch();
cek('Nama resmi jurusan tersimpan', $row && $row['jurusan'] === 'Teknik Pemesinan');
$koneksi->exec("DELETE FROM pendaftaran WHERE nisn='9988776600'");

echo "== Skenario: Hanya POST ==\n";
[$kode, $body] = http('GET', "$base/proses_pendaftaran.php");
cek('GET ditolak (405)', $kode === 405, "kode=$kode");

echo "== Skenario: Tanggal lahir masa depan ==\n";
$post = $dataValid; $post['nisn'] = '1111111111'; $post['tanggal_lahir'] = '2999-01-01';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Tidak disimpan', jumlahPendaftaran($koneksi) === $awal);
cek('Pesan tanggal', strpos($body, 'tidak valid atau di masa depan') !== false);

echo "== Skenario 9: Memilih jurusan RPL + kirim valid + cek MySQL ==\n";
$post = $dataValid; $post['nisn'] = '9988776655'; $post['jurusan'] = 'RPL';
[$kode, $body, $header] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('PRG redirect 302 ke hasil.php', $kode === 302 && stripos($header, 'Location: hasil.php') !== false, "kode=$kode");
cek('Data tersimpan', jumlahPendaftaran($koneksi) === $awal + 1);
$row = $koneksi->query("SELECT * FROM pendaftaran WHERE nisn='9988776655'")->fetch();
cek('Jurusan RPL di DB', $row && $row['jurusan'] === 'RPL');
cek('NISN disimpan VARCHAR 10 digit', $row && $row['nisn'] === '9988776655');

echo "== Skenario 16: Membuka halaman hasil (sesi valid) ==\n";
[$kode, $body] = http('GET', "$base/hasil.php", [], $jar);
cek('HTTP 200', $kode === 200, "kode=$kode");
cek('Pendaftaran berhasil', strpos($body, 'Pendaftaran Berhasil') !== false || strpos($body, 'Pendaftaran berhasil') !== false);
cek('Nama dari DB', strpos($body, 'Budi Santoso') !== false);
cek('NISN dari DB', strpos($body, '9988776655') !== false);
cek('Jurusan dari DB', strpos($body, 'RPL') !== false);
cek('Tanggal pendaftaran', strpos($body, 'Tanggal pendaftaran') !== false);
cek('Tersimpan ke database', strpos($body, 'tersimpan ke database') !== false);

echo "== Skenario 10: Memilih jurusan TKJ ==\n";
$post = $dataValid; $post['nisn'] = '9988776654'; $post['nama_lengkap'] = 'Siti Aminah'; $post['jenis_kelamin'] = 'Perempuan'; $post['jurusan'] = 'TKJ';
[$kode, $body, $header] = http('POST', "$base/proses_pendaftaran.php", $post, tempnam(sys_get_temp_dir(), 'ppdb_'));
cek('Sukses', $kode === 302, "kode=$kode");
$row = $koneksi->query("SELECT jurusan FROM pendaftaran WHERE nisn='9988776654'")->fetch();
cek('Jurusan TKJ di DB', $row && $row['jurusan'] === 'TKJ');
cek('Jenis kelamin Perempuan di DB', (bool)$koneksi->query("SELECT 1 FROM pendaftaran WHERE nisn='9988776654' AND jenis_kelamin='Perempuan'")->fetchColumn());

echo "== Skenario 15: Mengirim NISN duplikat ==\n";
$sebelum = jumlahPendaftaran($koneksi);
$post = $dataValid; $post['nisn'] = '9988776655'; $post['nama_lengkap'] = 'Penyusup';
[$kode, $body] = http('POST', "$base/proses_pendaftaran.php", $post, $jar);
cek('Pesan NISN sudah digunakan', strpos($body, 'sudah') !== false && stripos($body, 'NISN') !== false);
cek('Tombol kembali ke formulir', strpos($body, 'formulir.php') !== false);
cek('Tidak menambah baris', jumlahPendaftaran($koneksi) === $sebelum);
cek('Data lama tidak tertimpa', (bool)$koneksi->query("SELECT 1 FROM pendaftaran WHERE nisn='9988776655' AND nama_lengkap='Budi Santoso'")->fetchColumn());

echo "== Skenario keamanan: output di-escape (XSS) ==\n";
$post = $dataValid; $post['nisn'] = '7777777777'; $post['nama_lengkap'] = '<script>alert(1)</script>';
$jarX = tempnam(sys_get_temp_dir(), 'ppdb_');
http('POST', "$base/proses_pendaftaran.php", $post, $jarX);
[$kode, $body] = http('GET', "$base/hasil.php", [], $jarX);
cek('HTML di-escape', strpos($body, '<script>alert(1)</script>') === false && strpos($body, '&lt;script&gt;') !== false);
// bersihkan
$koneksi->exec("DELETE FROM pendaftaran WHERE nisn='7777777777'");

echo "== Skenario 16b: hasil tanpa sesi ==\n";
[$kode, $body] = http('GET', "$base/hasil.php", [], tempnam(sys_get_temp_dir(), 'ppdb_'));
cek('Pesan tidak ada sesi', strpos($body, 'Tidak ada data pendaftaran') !== false || strpos($body, 'tanpa sesi') !== false);
cek('Arahkan ke halaman utama', strpos($body, 'index.php') !== false);

// bersihkan data uji, kembalikan tabel seperti semula
$koneksi->exec("DELETE FROM pendaftaran WHERE nisn IN ('9988776655','9988776654','7777777777','1111111111')");
@unlink($jar);

echo "\n====================\n";
echo "Lulus: $lulus, Gagal: $gagal\n";
exit($gagal === 0 ? 0 : 1);
