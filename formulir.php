<?php
// formulir.php - Formulir pendaftaran peserta didik baru.
// Validasi client-side di assets/js/script.js; server-side di proses_pendaftaran.php.
// CSS global murni (tidak ada Bootstrap). Modal konfirmasi = <dialog> native + vanilla JS.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran - PPDB Online SMK PGRI 2 PONOROGO</title>
    <meta name="robots" content="noindex">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>

<!-- ================= HEADER / NAV ================= -->
<header class="site-header">
    <nav class="container nav" aria-label="Navigasi utama">
        <a class="brand" href="index.php">
            <span class="brand-mark" aria-hidden="true">SP</span>
            <span class="brand-name">SMK PGRI 2 PONOROGO<small>PPDB Online</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav-menu" aria-label="Buka menu navigasi">
            <span aria-hidden="true">&#9776;</span> Menu
        </button>
        <ul class="nav-menu" id="nav-menu">
            <li><a href="index.php#beranda">Beranda</a></li>
            <li><a href="index.php#kompetensi">Kompetensi Keahlian</a></li>
            <li><a href="index.php#pendaftaran">Pendaftaran</a></li>
            <li><a href="index.php#kontak">Kontak</a></li>
            <li><a class="btn btn-light btn-sm" href="formulir.php" aria-current="page">Daftar Peserta Didik Baru</a></li>
        </ul>
    </nav>
</header>

<main id="main" class="section">
    <div class="container form-card">
        <h1 class="section-title">Formulir Pendaftaran Peserta Didik Baru</h1>
        <p class="section-sub">Isi semua data dengan benar. Kolom bertanda <span class="required-mark">*</span> wajib diisi.</p>

        <div id="form-alert" class="alert alert-danger form-alert" role="alert" hidden></div>

        <form id="form-ppdb" action="proses_pendaftaran.php" method="post" novalidate class="card form-card">

            <!-- ============ GRUP 1: IDENTITAS CALON SISWA ============ -->
            <fieldset>
                <legend>Identitas calon siswa</legend>

                <div class="form-row">
                    <label class="form-label" for="nama_lengkap">Nama lengkap <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                           maxlength="100" required autocomplete="name" placeholder="Nama lengkap sesuai ijazah"
                           aria-describedby="err-nama_lengkap nama-counter">
                    <div class="field-hint"><span id="nama-counter" aria-live="polite">0 / 100 karakter</span></div>
                    <div class="invalid-feedback" id="err-nama_lengkap">Nama lengkap wajib diisi (maksimal 100 karakter).</div>
                </div>

                <div class="form-row">
                    <label class="form-label" for="nisn">NISN <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="text" class="form-control" id="nisn" name="nisn"
                           inputmode="numeric" maxlength="10" required autocomplete="off"
                           placeholder="10 digit angka" pattern="[0-9]{10}"
                           aria-describedby="err-nisn nisn-indikator">
                    <div class="field-hint"><span id="nisn-indikator" aria-live="polite">0 / 10 digit</span></div>
                    <div class="invalid-feedback" id="err-nisn">NISN wajib diisi dan tepat 10 digit angka.</div>
                </div>

                <fieldset class="form-row" style="border:0; padding:0; margin:0; background:none;">
                    <legend class="form-label" style="padding:0;">Jenis kelamin <span class="required-mark" aria-hidden="true">*</span></legend>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk-laki" value="Laki-laki" required>
                        <label class="form-check-label" for="jk-laki">Laki-laki</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk-perempuan" value="Perempuan">
                        <label class="form-check-label" for="jk-perempuan">Perempuan</label>
                    </div>
                    <div class="invalid-feedback" id="err-jenis_kelamin">Pilih jenis kelamin.</div>
                </fieldset>

                <div class="form-row">
                    <label class="form-label" for="alamat">Alamat <span class="required-mark" aria-hidden="true">*</span></label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required placeholder="Alamat lengkap tempat tinggal" aria-describedby="err-alamat"></textarea>
                    <div class="invalid-feedback" id="err-alamat">Alamat wajib diisi.</div>
                </div>
            </fieldset>

            <!-- ============ GRUP 2: INFORMASI KELAHIRAN ============ -->
            <fieldset>
                <legend>Informasi kelahiran</legend>
                <div class="form-row">
                    <label class="form-label" for="tempat_lahir">Tempat lahir <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                           maxlength="50" required autocomplete="off" placeholder="Contoh: Ponorogo" aria-describedby="err-tempat_lahir">
                    <div class="invalid-feedback" id="err-tempat_lahir">Tempat lahir wajib diisi (maksimal 50 karakter).</div>
                </div>
                <div class="form-row">
                    <label class="form-label" for="tanggal_lahir">Tanggal lahir <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required aria-describedby="err-tanggal_lahir">
                    <div class="invalid-feedback" id="err-tanggal_lahir">Tanggal lahir wajib diisi, harus valid, dan tidak boleh di masa depan.</div>
                </div>
            </fieldset>

            <!-- ============ GRUP 3: INFORMASI SEKOLAH ============ -->
            <fieldset>
                <legend>Informasi sekolah</legend>
                <div class="form-row">
                    <label class="form-label" for="asal_sekolah">Asal sekolah <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah"
                           maxlength="100" required autocomplete="off" placeholder="Nama sekolah asal" aria-describedby="err-asal_sekolah">
                    <div class="invalid-feedback" id="err-asal_sekolah">Asal sekolah wajib diisi (maksimal 100 karakter).</div>
                </div>
            </fieldset>

            <!-- ============ GRUP 4: KONTAK DAN PILIHAN JURUSAN ============ -->
            <fieldset>
                <legend>Kontak dan pilihan jurusan</legend>
                <div class="form-row">
                    <label class="form-label" for="no_hp">Nomor HP <span class="required-mark" aria-hidden="true">*</span></label>
                    <input type="tel" class="form-control" id="no_hp" name="no_hp"
                           inputmode="numeric" maxlength="15" required autocomplete="tel" placeholder="Contoh: 081234567890" aria-describedby="err-no_hp">
                    <div class="field-hint">Hanya angka, panjang 10 sampai 15 digit.</div>
                    <div class="invalid-feedback" id="err-no_hp">Nomor HP wajib diisi, hanya angka, panjang 10 sampai 15 digit.</div>
                </div>
                <div class="form-row">
                    <label class="form-label" for="jurusan">Pilihan jurusan <span class="required-mark" aria-hidden="true">*</span></label>
                    <select class="form-select" id="jurusan" name="jurusan" required aria-describedby="err-jurusan">
                        <option value="">Pilih jurusan</option>
                        <option value="Teknik Pemesinan">Teknik Pemesinan</option>
                        <option value="Teknik Kendaraan Ringan">Teknik Kendaraan Ringan</option>
                        <option value="Teknik Alat Berat">Teknik Alat Berat</option>
                        <option value="Teknik dan Bisnis Sepeda Motor">Teknik dan Bisnis Sepeda Motor</option>
                        <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan (TKJ)</option>
                        <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak (RPL)</option>
                        <option value="Desain Komunikasi Visual">Desain Komunikasi Visual</option>
                        <option value="Teknik Perbaikan Body Otomotif">Teknik Perbaikan Body Otomotif</option>
                        <option value="Teknik Pengelasan">Teknik Pengelasan</option>
                    </select>
                    <div class="invalid-feedback" id="err-jurusan">Pilih salah satu kompetensi keahlian sekolah.</div>
                    <div id="info-jurusan" class="jurusan-info" hidden aria-live="polite"></div>
                </div>
            </fieldset>

            <div class="form-actions">
                <a class="btn btn-secondary" href="index.php">Kembali</a>
                <button type="button" class="btn btn-primary" id="btn-konfirmasi">Periksa Data &amp; Konfirmasi</button>
            </div>
        </form>
    </div>
</main>

<!-- ================= MODAL KONFIRMASI (native dialog) ================= -->
<dialog class="modal" id="modalKonfirmasi" aria-labelledby="modalKonfirmasiLabel">
    <div class="modal-header">
        <h2 class="modal-title" id="modalKonfirmasiLabel">Konfirmasi Data Pendaftaran</h2>
        <button type="button" class="modal-close" id="modal-close" aria-label="Tutup">&times;</button>
    </div>
    <div class="modal-body">
        <p class="muted small" style="margin-bottom: var(--space-3);">Periksa kembali data berikut sebelum mengirim pendaftaran.</p>
        <div class="receipt">
            <div class="summary-row"><span class="summary-label">Nama lengkap</span><span class="summary-value" id="modal-nama"></span></div>
            <div class="summary-row"><span class="summary-label">NISN</span><span class="summary-value" id="modal-nisn"></span></div>
            <div class="summary-row"><span class="summary-label">Tempat lahir</span><span class="summary-value" id="modal-tempat_lahir"></span></div>
            <div class="summary-row"><span class="summary-label">Tanggal lahir</span><span class="summary-value" id="modal-tanggal_lahir"></span></div>
            <div class="summary-row"><span class="summary-label">Jenis kelamin</span><span class="summary-value" id="modal-jenis_kelamin"></span></div>
            <div class="summary-row"><span class="summary-label">Alamat</span><span class="summary-value" id="modal-alamat"></span></div>
            <div class="summary-row"><span class="summary-label">Asal sekolah</span><span class="summary-value" id="modal-asal_sekolah"></span></div>
            <div class="summary-row"><span class="summary-label">Nomor HP</span><span class="summary-value" id="modal-no_hp"></span></div>
            <div class="summary-row"><span class="summary-label">Jurusan</span><span class="summary-value" id="modal-jurusan"></span></div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" id="modal-cancel">Kembali perbaiki data</button>
        <button type="submit" form="form-ppdb" class="btn btn-primary" id="btn-submit">
            <span class="spinner" hidden aria-hidden="true" id="submit-spinner"></span>
            <span id="submit-text">Ya, Kirim Pendaftaran</span>
        </button>
    </div>
</dialog>

<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong>SMK PGRI 2 PONOROGO</strong><br>
            <span>Sekolah Industri Berbasis Pondok Pesantren &middot; Terbukti Lebih Maju</span><br>
            <span>PPDB Online. Jl. Soekarno Hatta, Kertosari, Babadan, Ponorogo 63491 &middot; (0352) 461821</span>
        </div>
    </div>
</footer>

<script src="assets/js/site.js" defer></script>
<script src="assets/js/script.js" defer></script>
</body>
</html>
