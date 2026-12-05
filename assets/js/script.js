/* ============================================================
   assets/js/script.js
   Validasi client-side (JavaScript Vanilla) + lima event wajib.
   Tidak memakai Bootstrap JS. Modal konfirmasi = <dialog> native.

   KELIMA EVENT (semua memakai addEventListener):
   1) onclick   -> tombol "Periksa Data & Konfirmasi" (id=btn-konfirmasi)
   2) onchange  -> pilihan jurusan (id=jurusan) tampilkan info jurusan
   3) oninput   -> ketik nama (id=nama_lengkap) hitung karakter
   4) onsubmit  -> kirim form (id=form-ppdb) validasi lengkap + cegah kirim
   5) onkeyup   -> ketik NISN (id=nisn) cek format + indikator digit
   ============================================================ */
(function () {
    'use strict';

    var form = document.getElementById('form-ppdb');
    if (!form) { return; }

    var formAlert   = document.getElementById('form-alert');
    var namaInput   = document.getElementById('nama_lengkap');
    var nisnInput   = document.getElementById('nisn');
    var jurusanSel  = document.getElementById('jurusan');
    var infoJurusan = document.getElementById('info-jurusan');
    var btnKonfirm  = document.getElementById('btn-konfirmasi');
    var btnSubmit   = document.getElementById('btn-submit');
    var submitText  = document.getElementById('submit-text');
    var submitSpin  = document.getElementById('submit-spinner');
    var modalEl     = document.getElementById('modalKonfirmasi');

    var MAX_NAMA = 100;
    var NISN_LEN = 10;
    var HP_MIN   = 10;
    var HP_MAX   = 15;

    /* ---------- util ---------- */
    function val(name) {
        var el = form.querySelector('[name="' + name + '"]');
        return el ? el.value : '';
    }
    function feedbackEl(name) { return document.getElementById('err-' + name); }
    function setFeedback(name, pesan) {
        var fb = feedbackEl(name);
        if (!fb) { return; }
        fb.textContent = pesan || '';
        fb.style.display = pesan ? 'block' : 'none';
    }
    function tandai(name, valid, pesan) {
        var els = form.querySelectorAll('[name="' + name + '"]');
        for (var i = 0; i < els.length; i++) {
            els[i].classList.toggle('is-invalid', !valid);
            els[i].classList.toggle('is-valid', valid);
            els[i].setCustomValidity(valid ? '' : (pesan || 'Data tidak valid.'));
        }
        setFeedback(name, valid ? '' : pesan);
    }

    /* ---------- modal native ---------- */
    function modalShow() { if (modalEl && modalEl.showModal) { modalEl.showModal(); } }
    function modalHide() { if (modalEl && modalEl.open) { modalEl.close(); } }

    /* ---------- validasi tanggal ---------- */
    function tanggalValid(s) {
        if (!/^\d{4}-\d{2}-\d{2}$/.test(s)) { return false; }
        var d = new Date(s + 'T00:00:00');
        if (isNaN(d.getTime())) { return false; }
        var p = s.split('-');
        if (d.getFullYear() !== Number(p[0]) || d.getMonth() + 1 !== Number(p[1]) || d.getDate() !== Number(p[2])) { return false; }
        var today = new Date(); today.setHours(0, 0, 0, 0);
        return d.getTime() <= today.getTime();
    }

    /* ---------- 9 kompetensi keahlian resmi + legacy ---------- */
    var JURUSAN = [
        'Teknik Pemesinan', 'Teknik Kendaraan Ringan', 'Teknik Alat Berat',
        'Teknik dan Bisnis Sepeda Motor', 'Teknik Komputer dan Jaringan',
        'Rekayasa Perangkat Lunak', 'Desain Komunikasi Visual',
        'Teknik Perbaikan Body Otomotif', 'Teknik Pengelasan', 'RPL', 'TKJ'
    ];
    var INFO = {
        'Rekayasa Perangkat Lunak': '<strong>Rekayasa Perangkat Lunak (RPL).</strong> Mempelajari perancangan, pembuatan, dan pengujian perangkat lunak.',
        'Teknik Komputer dan Jaringan': '<strong>Teknik Komputer dan Jaringan (TKJ).</strong> Mempelajari perakitan komputer, jaringan, dan pemeliharaan sistem.',
        'RPL': '<strong>Rekayasa Perangkat Lunak (RPL).</strong> Mempelajari perancangan, pembuatan, dan pengujian perangkat lunak.',
        'TKJ': '<strong>Teknik Komputer dan Jaringan (TKJ).</strong> Mempelajari perakitan komputer, jaringan, dan pemeliharaan sistem.'
    };

    /* ---------- validasi satu field ---------- */
    function validasiField(name) {
        switch (name) {
            case 'nama_lengkap': {
                var nama = val('nama_lengkap').trim();
                if (nama === '') { tandai(name, false, 'Nama lengkap wajib diisi.'); return false; }
                if (nama.length > MAX_NAMA) { tandai(name, false, 'Nama lengkap maksimal 100 karakter.'); return false; }
                tandai(name, true); return true;
            }
            case 'nisn': {
                var nisn = val('nisn').trim();
                if (nisn === '') { tandai(name, false, 'NISN wajib diisi.'); return false; }
                if (!/^\d{10}$/.test(nisn)) { tandai(name, false, 'NISN harus tepat 10 digit angka.'); return false; }
                tandai(name, true); return true;
            }
            case 'tempat_lahir': {
                var tl = val('tempat_lahir').trim();
                if (tl === '') { tandai(name, false, 'Tempat lahir wajib diisi.'); return false; }
                if (tl.length > 50) { tandai(name, false, 'Tempat lahir maksimal 50 karakter.'); return false; }
                tandai(name, true); return true;
            }
            case 'tanggal_lahir': {
                var t = val('tanggal_lahir');
                if (t === '') { tandai(name, false, 'Tanggal lahir wajib diisi.'); return false; }
                if (!tanggalValid(t)) { tandai(name, false, 'Tanggal lahir tidak valid atau di masa depan.'); return false; }
                tandai(name, true); return true;
            }
            case 'jenis_kelamin': {
                var jk = form.querySelector('input[name="jenis_kelamin"]:checked');
                if (!jk) { tandai(name, false, 'Pilih jenis kelamin.'); return false; }
                tandai(name, true); return true;
            }
            case 'alamat': {
                if (val('alamat').trim() === '') { tandai(name, false, 'Alamat wajib diisi.'); return false; }
                tandai(name, true); return true;
            }
            case 'asal_sekolah': {
                var asal = val('asal_sekolah').trim();
                if (asal === '') { tandai(name, false, 'Asal sekolah wajib diisi.'); return false; }
                if (asal.length > 100) { tandai(name, false, 'Asal sekolah maksimal 100 karakter.'); return false; }
                tandai(name, true); return true;
            }
            case 'no_hp': {
                var hp = val('no_hp').trim();
                if (hp === '') { tandai(name, false, 'Nomor HP wajib diisi.'); return false; }
                if (!/^\d+$/.test(hp)) { tandai(name, false, 'Nomor HP hanya boleh angka.'); return false; }
                if (hp.length < HP_MIN || hp.length > HP_MAX) { tandai(name, false, 'Nomor HP panjang ' + HP_MIN + ' sampai ' + HP_MAX + ' digit.'); return false; }
                tandai(name, true); return true;
            }
            case 'jurusan': {
                var j = val('jurusan');
                if (j === '') { tandai(name, false, 'Pilih salah satu kompetensi keahlian sekolah.'); return false; }
                if (JURUSAN.indexOf(j) === -1) { tandai(name, false, 'Jurusan tidak valid. Pilih salah satu kompetensi keahlian sekolah.'); return false; }
                tandai(name, true); return true;
            }
            default: return true;
        }
    }

    /* ---------- validasi seluruh form ---------- */
    var NAMA_FIELD = ['nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'asal_sekolah', 'no_hp', 'jurusan'];
    function validasiSemua() {
        var ok = true;
        for (var i = 0; i < NAMA_FIELD.length; i++) { if (!validasiField(NAMA_FIELD[i])) { ok = false; } }
        tampilkanAlert(ok); return ok;
    }
    function tampilkanAlert(ok) {
        if (!formAlert) { return; }
        if (ok) { formAlert.hidden = true; formAlert.textContent = ''; return; }
        formAlert.hidden = false; formAlert.textContent = 'Ada data yang belum benar. Periksa kolom yang ditandai.';
    }

    /* EVENT 1 - onclick */
    if (btnKonfirm) {
        btnKonfirm.addEventListener('click', function () {
            if (!validasiSemua()) { return; }
            isiModalKonfirmasi(); modalShow();
        });
    }

    /* EVENT 2 - onchange */
    if (jurusanSel) {
        jurusanSel.addEventListener('change', function () {
            var pilihan = jurusanSel.value;
            if (infoJurusan) {
                if (INFO[pilihan]) { infoJurusan.innerHTML = INFO[pilihan]; infoJurusan.hidden = false; }
                else { infoJurusan.hidden = true; infoJurusan.innerHTML = ''; }
            }
            validasiField('jurusan');
        });
    }

    /* EVENT 3 - oninput */
    var namaCounter = document.getElementById('nama-counter');
    if (namaInput) {
        namaInput.addEventListener('input', function () {
            if (namaCounter) { namaCounter.textContent = namaInput.value.length + ' / ' + MAX_NAMA + ' karakter'; }
            validasiField('nama_lengkap');
        });
    }

    /* EVENT 4 - onsubmit */
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (!validasiSemua()) { return; }
        if (btnSubmit) { btnSubmit.disabled = true; }
        if (submitSpin) { submitSpin.hidden = false; }
        if (submitText) { submitText.textContent = 'Mengirim...'; }
        modalHide();
        form.submit();  // kirim tanpa memicu ulang event submit
    });

    /* EVENT 5 - onkeyup */
    var nisnIndikator = document.getElementById('nisn-indikator');
    if (nisnInput) {
        nisnInput.addEventListener('keyup', function () {
            var v = nisnInput.value.trim(); var n = v.length; var valid = /^\d{10}$/.test(v);
            if (nisnIndikator) { var status = valid ? 'format valid' : (n < NISN_LEN ? 'belum cukup digit' : 'format tidak valid'); nisnIndikator.textContent = n + ' / ' + NISN_LEN + ' digit, ' + status; }
            validasiField('nisn');
        });
    }

    /* live validasi field lain */
    ['tempat_lahir', 'tanggal_lahir', 'alamat', 'asal_sekolah', 'no_hp'].forEach(function (name) {
        var el = form.querySelector('[name="' + name + '"]'); if (el) { el.addEventListener('input', function () { validasiField(name); }); }
    });
    var elTgl = form.querySelector('[name="tanggal_lahir"]'); if (elTgl) { elTgl.addEventListener('change', function () { validasiField('tanggal_lahir'); }); }
    var jks = form.querySelectorAll('input[name="jenis_kelamin"]');
    for (var i = 0; i < jks.length; i++) { jks[i].addEventListener('change', function () { validasiField('jenis_kelamin'); }); }

    /* modal: tutup (native, Escape didukung dialog, tombol tutup/batal) */
    var modalCloseBtn = document.getElementById('modal-close'); if (modalCloseBtn) { modalCloseBtn.addEventListener('click', modalHide); }
    var modalCancelBtn = document.getElementById('modal-cancel'); if (modalCancelBtn) { modalCancelBtn.addEventListener('click', modalHide); }
    if (modalEl) {
        modalEl.addEventListener('click', function (e) { if (e.target === modalEl) { modalHide(); } });  // klik backdrop
    }

    /* isi modal dari input (aman, textContent) */
    function isiModalKonfirmasi() {
        var jk = form.querySelector('input[name="jenis_kelamin"]:checked');
        setText('modal-nama', val('nama_lengkap').trim());
        setText('modal-nisn', val('nisn').trim());
        setText('modal-tempat_lahir', val('tempat_lahir').trim());
        setText('modal-tanggal_lahir', val('tanggal_lahir'));
        setText('modal-jenis_kelamin', jk ? jk.value : '');
        setText('modal-alamat', val('alamat').trim());
        setText('modal-asal_sekolah', val('asal_sekolah').trim());
        setText('modal-no_hp', val('no_hp').trim());
        setText('modal-jurusan', val('jurusan'));
    }
    function setText(id, teks) { var el = document.getElementById(id); if (el) { el.textContent = teks; } }
})();
