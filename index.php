<?php
// index.php - Landing page PPDB Online SMK PGRI 2 PONOROGO
// Tidak menampilkan data dari database; hanya informasi statis yang aman.
// Fakta sekolah diambil dari website resmi https://smkpgri2ponorogo.sch.id/
// Tidak mengarang info resmi sekolah. CSS global murni (tidak ada Bootstrap).
// antislop DURING + Taste Skill. Dial ENERGY 1 / RHYTHM 2 / MOTION 1.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PPDB Online - SMK PGRI 2 PONOROGO</title>
    <meta name="description" content="Pendaftaran Peserta Didik Baru online SMK PGRI 2 Ponorogo, sekolah industri berbasis pondok pesantren. PPDB Online SMK PGRI 2 Ponorogo.">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body id="beranda">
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
            <li><a href="#beranda">Beranda</a></li>
            <li><a href="#mengapa">Mengapa Memilih</a></li>
            <li><a href="#kompetensi">Kompetensi Keahlian</a></li>
            <li><a href="#pendaftaran">Pendaftaran</a></li>
            <li><a href="#kontak">Kontak</a></li>
            <li><a class="btn btn-light btn-sm" href="formulir.php">Daftar Peserta Didik Baru</a></li>
        </ul>
    </nav>
</header>

<main id="main">
    <!-- ================= HERO ================= -->
    <section class="hero" aria-labelledby="hero-title">
        <!-- anti-slop R-40: hero <img> nyata, tidak lazy, fetchpriority high; overlay menjamin kontras -->
        <img class="hero-bg" src="hero.jpg" width="800" height="544" alt="Foto hero SMK PGRI 2 Ponorogo" fetchpriority="high">
        <div class="hero-overlay" aria-hidden="true"></div>
        <div class="container hero-content">
            <p class="hero-tagline">Sekolah Industri Berbasis Pondok Pesantren &middot; Terbukti Lebih Maju</p>
            <h1 id="hero-title">Selamat Datang di SMK PGRI 2 Ponorogo</h1>
            <p class="lead">
                Sekolah menengah kejuruan swasta akreditasi A di Ponorogo. Buka pendaftaran peserta didik baru
                secara online: isi formulir, periksa data, konfirmasi, dan lihat hasil pendaftaran Anda.
            </p>
            <div class="btn-row mt-3">
                <a class="btn btn-primary" href="formulir.php">Daftar Peserta Didik Baru</a>
                <a class="btn btn-light" href="#kompetensi">Lihat Kompetensi Keahlian</a>
            </div>
        </div>
    </section>

    <!-- ================= MENGAPA MEMILIH ================= -->
    <section id="mengapa" class="section" aria-labelledby="mengapa-title" style="background: var(--color-surface); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
        <div class="container">
            <h2 id="mengapa-title" class="section-title">Mengapa Memilih SMK PGRI 2 Ponorogo</h2>
            <p class="section-sub">
                SMK PGRI 2 Ponorogo menawarkan pendidikan yang tidak hanya terbatas pada mata pelajaran akademik.
                Sekolah ini menekankan pembentukan karakter, keterampilan kepemimpinan, serta keterlibatan dalam komunitas,
                sehingga siswa tidak hanya unggul secara akademis tetapi juga tumbuh menjadi pribadi yang peduli dan bertanggung jawab.
            </p>
            <p class="mb-4">
                Berstatus sekolah industri berbasis pondok pesantren, sekolah ini berkultur lingkungan, berdisiplin,
                dan menerapkan kerja sama dengan dunia usaha dan industri. Motto sekolah: <strong>Terbukti Lebih Maju</strong>.
                (sumber: website resmi sekolah)
            </p>
            <div class="btn-row">
                <a class="btn btn-primary" href="formulir.php">Daftar Peserta Didik Baru</a>
                <a class="btn btn-secondary" href="https://smkpgri2ponorogo.sch.id/" target="_blank" rel="noopener">Tentang Kami</a>
            </div>
        </div>
    </section>

    <!-- ================= KEUNGGULAN (fakta resmi) ================= -->
    <section id="keunggulan" class="section" aria-labelledby="keunggulan-title">
        <div class="container">
            <h2 id="keunggulan-title" class="section-title">Keunggulan SMK PGRI 2 Ponorogo</h2>
            <p class="section-sub">Fakta resmi sekolah. Tidak ada angka yang dikarang; sumber tiap butir ada di website sekolah.</p>
            <!-- sumber: website sekolah smkpgri2ponorogo.sch.id -->
            <dl class="facts">
                <div><dt>Akreditasi</dt><dd>A</dd></div>
                <div><dt>Kompetensi keahlian</dt><dd>9 jurusan</dd></div>
                <div><dt>Tahun berdiri</dt><dd>1984</dd></div>
                <div><dt>NPSN</dt><dd>20510106</dd></div>
                <div><dt>Kurikulum</dt><dd>K13 Revisi 2018</dd></div>
                <div><dt>Status</dt><dd>Swasta</dd></div>
                <div><dt>Pendidikan karakter</dt><dd>TARUNA</dd></div>
                <div><dt>Kerja sama</dt><dd>Dunia usaha &amp; industri</dd></div>
                <div><dt>Kode pos</dt><dd>63491</dd></div>
            </dl>
            <p class="muted small" style="margin-top: var(--space-4);">
                Semua siswa diberdayakan mengembangkan potensi terbaiknya; pembentukan karakter dan pembelajaran sosial-emosional
                menjadi bagian dari pendidikan, bukan sekadar hasil akademik.
            </p>
        </div>
    </section>

    <!-- ================= KOMPETENSI KEAHLIAN ================= -->
    <section id="kompetensi" class="section" aria-labelledby="kompetensi-title" style="background: var(--color-surface); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
        <div class="container">
            <h2 id="kompetensi-title" class="section-title">Kompetensi Keahlian</h2>
            <p class="section-sub">
                Kami menawarkan 9 kompetensi keahlian resmi SMK PGRI 2 Ponorogo untuk memberikan pendidikan
                yang menyeluruh dan mempersiapkan siswa meraih kesuksesan. (sumber: website sekolah)
            </p>
            <ul class="kompetensi-list">
                <li>Teknik Pemesinan</li>
                <li>Teknik Kendaraan Ringan</li>
                <li>Teknik Alat Berat</li>
                <li>Teknik dan Bisnis Sepeda Motor</li>
                <li>Teknik Komputer dan Jaringan (TKJ)</li>
                <li>Rekayasa Perangkat Lunak (RPL)</li>
                <li>Desain Komunikasi Visual (Multimedia)</li>
                <li>Teknik Perbaikan Body Otomotif</li>
                <li>Teknik Pengelasan</li>
            </ul>
            <div class="card" style="margin-top: var(--space-4);">
                <h3>Pendaftaran online di aplikasi ini</h3>
                <p>Formulir PPDB online di website ini membuka pilihan <strong>9 kompetensi keahlian</strong> resmi SMK PGRI 2 Ponorogo di atas. Pilih salah satu saat mengisi formulir.</p>
                <a class="btn btn-primary" href="formulir.php">Daftar peserta didik baru</a>
            </div>
        </div>
    </section>

    <!-- ================= ALUR PENDAFTARAN ================= -->
    <section id="pendaftaran" class="section" aria-labelledby="pendaftaran-title">
        <div class="container">
            <div style="display:grid; gap: var(--space-6); grid-template-columns: 1fr;">
                <div>
                    <h2 id="pendaftaran-title" class="section-title">Alur Pendaftaran</h2>
                    <p class="section-sub" style="margin-bottom:0;">Empat langkah sederhana untuk mendaftar lewat website ini. Persiapan administrasi resmi mengikuti ketentuan sekolah.</p>
                </div>
                <ol class="alur">
                    <li><strong>Isi formulir.</strong> Lengkapi data diri, kelahiran, sekolah, dan kontak. Kolom bertanda * wajib diisi.</li>
                    <li><strong>Periksa data.</strong> Sistem memvalidasi data secara otomatis di peramban dan server.</li>
                    <li><strong>Konfirmasi.</strong> Periksa ringkasan data pada kotak konfirmasi sebelum mengirim.</li>
                    <li><strong>Selesai.</strong> Lihat halaman hasil dan kartu bukti pendaftaran digital dari data tersimpan.</li>
                </ol>
            </div>
        </div>
    </section>

    <!-- ================= INFORMASI PENDAFTARAN ================= -->
    <section id="informasi" class="section" aria-labelledby="informasi-title" style="background: var(--color-surface); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
        <div class="container" style="max-width: 760px;">
            <h2 id="informasi-title" class="section-title">Informasi Pendaftaran</h2>
            <p class="section-sub">Kebutuhan data untuk mendaftar di PPDB Online SMK PGRI 2 Ponorogo.</p>
            <div class="card">
                <ul style="margin-bottom: var(--space-3);">
                    <li>Siapkan data diri calon peserta didik, termasuk <strong>NISN 10 digit</strong>.</li>
                    <li>Siapkan data kelahiran, alamat, asal sekolah, dan nomor HP aktif.</li>
                    <li>Pilih salah satu dari 9 kompetensi keahlian sekolah.</li>
                    <li>Isi formulir, periksa ringkasan data, lalu kirim pendaftaran.</li>
                    <li>Data yang valid akan disimpan ke database dan Anda melihat halaman hasil.</li>
                </ul>
                <p class="muted small" style="margin-bottom:0;">
                    Catatan: syarat administrasi dan jalur pendaftaran resmi sekolah (dokumen, biaya, gelombang, jadwal)
                    mengikuti pengumuman SMK PGRI 2 Ponorogo. Website ini hanya mencatat data pendaftaran online.
                    Informasi resmi: <a href="https://smkpgri2ponorogo.sch.id/2020/03/02/ppdb-2024-2025/" target="_blank" rel="noopener">PPDB SMK PGRI 2 Ponorogo</a>.
                </p>
            </div>
        </div>
    </section>

    <!-- ================= KONTAK ================= -->
    <section id="kontak" class="section" aria-labelledby="kontak-title" style="background: var(--color-surface); border-top: 1px solid var(--color-border);">
        <div class="container" style="max-width: 760px;">
            <h2 id="kontak-title" class="section-title">Hubungi Kami</h2>
            <p class="section-sub">Untuk informasi pendaftaran, hubungi SMK PGRI 2 Ponorogo. (data resmi website sekolah)</p>
            <address class="card contact-list">
                <p><strong>Alamat</strong><br>Jl. Soekarno Hatta, Kertosari, Kec. Babadan, Kab. Ponorogo, Jawa Timur 63491</p>
                <p><strong>Telepon</strong><br><a href="tel:+62352461821">(0352) 461821</a></p>
                <p><strong>WhatsApp</strong><br><a href="https://wa.me/6285731637000?text=Assalamualaikum" target="_blank" rel="noopener">0857-3163-7000</a></p>
                <p><strong>Email</strong><br><a href="mailto:smkpgri2ponorogo@yahoo.com">smkpgri2ponorogo@yahoo.com</a></p>
                <p style="margin-bottom:0;"><strong>Website sekolah</strong><br><a href="https://smkpgri2ponorogo.sch.id/" target="_blank" rel="noopener">smkpgri2ponorogo.sch.id</a></p>
            </address>
        </div>
    </section>
</main>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong>SMK PGRI 2 PONOROGO</strong><br>
            <span>Sekolah Industri Berbasis Pondok Pesantren &middot; Terbukti Lebih Maju</span><br>
            <span>PPDB Online. Jl. Soekarno Hatta, Kertosari, Babadan, Ponorogo 63491 &middot; (0352) 461821</span>
        </div>
        <div>
            <a href="formulir.php">Daftar Peserta Didik Baru</a><br>
            <a href="https://smkpgri2ponorogo.sch.id/" target="_blank" rel="noopener">Website sekolah</a>
        </div>
    </div>
</footer>

<script src="assets/js/site.js" defer></script>
</body>
</html>
