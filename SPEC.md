# Spec: PPDB Online - SMK PGRI 2 Ponorogo

## Objective

Build a complete PPDB web application in the current workspace using PHP Native, MySQL/PDO, HTML, CSS, and vanilla JavaScript. Styling uses pure global CSS (`assets/css/style.css`); no Bootstrap, no Tailwind, no other CSS framework.

The public visitor must be able to read PPDB information, open the registration form, receive immediate client-side feedback, review entered data in a confirmation modal, submit valid data, and view a database-backed digital registration receipt.

## Assumptions

1. The application runs from the XAMPP document root, and the project folder is the deployed application root.
2. Local MySQL credentials are `root` with an empty password.
3. No CSS framework is loaded; one global stylesheet (`assets/css/style.css`) styles every page.
4. No login, administrator dashboard, fees, official schedule, or official address will be created because the requirements do not provide those facts.
5. The database result is authoritative and the registration ID is stored in a PHP session.

## Tech Stack

- PHP Native
- MySQL 8/compatible MariaDB with InnoDB and utf8mb4
- PDO with exceptions and non-emulated prepares
- HTML5
- CSS3 (global, no framework)
- Vanilla JavaScript

## Commands

No package build is required.

- Start Apache and MySQL: use XAMPP Control Panel.
- Create database/schema: open `http://localhost/phpmyadmin`, import `database/db_ppdb.sql`, or run `mysql < database/db_ppdb.sql`.
- Run application: `http://localhost/TUGAS_PAK_IBNU/ppdb/`
- PHP syntax check: `php -l index.php && php -l formulir.php && php -l proses_pendaftaran.php && php -l hasil.php && php -l config/koneksi.php`
- Manual test: open the application in a browser and test all scenarios in `dokumentasi/PENGUJIAN.md`.

## Project Structure

- `index.php`: public landing page
- `formulir.php`: registration form and client-side validation
- `proses_pendaftaran.php`: POST-only server validation and database insert
- `hasil.php`: session-gated database-backed receipt
- `config/koneksi.php`: PDO connection
- `database/db_ppdb.sql`: database and table definition
- `assets/css/style.css`: custom styles
- `assets/js/script.js`: required browser events and validation
- `assets/images/`: optional local visual assets
- `dokumentasi/`: diagrams, screenshots, installation, testing, and checklist

## Code Style

Use simple procedural PHP, clear file-local variables, and one responsibility per file. Use PDO prepared statements for every parameterized query:

```php
$stmt = $pdo->prepare(
    "INSERT INTO pendaftaran (nama_lengkap, nisn) VALUES (?, ?)"
);
$stmt->execute([$namaLengkap, $nisn]);
```

Keep HTML labels, input names, and database columns aligned. Escape every dynamic HTML value with `htmlspecialchars()` and use `POST` for mutation.

## Testing Strategy

Testing is manual through the browser and MySQL, because no framework or test dependency is added.

Required levels:
1. Syntax: PHP files with `php -l`.
2. Browser: responsive rendering and all five JavaScript event behaviors.
3. Validation: empty fields, 9/11-digit NISN, nonnumeric NISN, invalid phone number, no major, future birth date, and duplicate NISN.
4. Persistence: insert and retrieve a valid row in MySQL.
5. Session: direct access to `hasil.php` must be rejected without a valid registration ID.

## Boundaries

- Always: validate on both client and server, use prepared statements, escape output, preserve form data after modal cancellation, and test before reporting completion.
- Ask first: changing the required database schema, replacing Bootstrap with another UI library, or adding dependencies not requested.
- Never: use prohibited frameworks, concatenate untrusted input into SQL, expose the registration ID in URLs, fabricate official school facts, or claim tests were run if they were not.

## Success Criteria

1. The database contains `db_ppdb` and table `pendaftaran` with the specified columns and constraints.
2. The landing page, form, and result page render responsively in desktop and mobile layouts.
3. All five required JavaScript events use `addEventListener()` and can be demonstrated.
4. Confirmation is shown only after complete client-side validation and uses current form values.
5. Valid POST submissions are inserted once using PDO and reach `hasil.php` through redirect.
6. Duplicate NISN submissions return a clear in-page error and do not insert a row.
7. Direct or invalid access to `hasil.php` is safely handled.
8. Every dynamic database value is protected with `htmlspecialchars()`.
9. Installation, testing, file explanations, diagrams, and the exam checklist are documented.

## Open Questions

- No blocking questions remain from the supplied jobsheet.
- The project name folder remains the currently open folder `ppdb`; no official `UJIAN_PPDB_NAMA_SISWA` renaming is assumed.

## Amendments (user-confirmed)

- **9 kompetensi keahlian (schema change confirmed):** jurusan whitelist diperluas dari RPL/TKJ ke 9 kompetensi keahlian resmi SMK PGRI 2 Ponorogo (sumber https://smkpgri2ponorogo.sch.id/); kolom `jurusan` `VARCHAR(10)` -> `VARCHAR(50)`; nilai legacy `RPL`/`TKJ` tetap diterima. Nilai disimpan sebagai nama resmi jurusan (tidak mengarang kode).
- **School identity:** landing + form + hasil memakai data sekolah resmi (nama, tagline, motto, NPSN, akreditasi A, alamat, kontak) dari website sekolah; header memakai brand-mark teks "SP", tidak ada logo image.
- **Palet merek:** aksen gold `#FFB606` + `#8A5D00` + navy `#0B1F3A` + putih (gold sekolah dari CSS resmi; kontras WCAG AA diverifikasi perhitungan), menggantikan accent biru sebelumnya.
