# Validasi CertiChain Laragon Complete v2.0

Tanggal: 30 November 2026.

## Pemeriksaan yang sudah dilakukan
- Seluruh 37 file PHP pada source, konfigurasi, bootstrap, View, dan tool lulus `php -l` di lingkungan build (PHP 8.4.24).
- `composer.json`, `blockchain/package.json`, ABI JSON, CSS, route, layout, dan path View diperiksa secara statis.
- Properti `permittedURIChars` tersedia pada `app/Config/App.php` untuk kompatibilitas Router CodeIgniter 4.7.6.
- File bootstrap utama appstarter disertakan: `composer.json`, `spark`, `public/index.php`, `app/Config/Paths.php`, konfigurasi Boot, dan `.env`.
- Helper URL dan Form dikonfigurasi secara global dan juga dipanggil eksplisit oleh layout.
- Selector Keccak yang digunakan PHP dicocokkan dengan signature Solidity: `registerCertificate(bytes32,bytes32)` = `0xccf4a58b`, `revokeCertificate(bytes32)` = `0xc6cbc52a`, `getCertificateByCodeHash(bytes32)` = `0x3c240768`.
- SQL memakai `CREATE TABLE IF NOT EXISTS` dan tidak menjalankan `DROP TABLE`.
- ZIP lulus pemeriksaan integritas; DOCX dan PPTX terverifikasi dapat dibaca. Laporan Word dirender dan ditinjau secara visual menjadi 38 halaman; slide presentasi berisi 10 slide.
- CSS `public/assets/css/app.css`, layout `app/Views/layout.php`, dan seluruh View utama tersedia dalam paket.

## Pemeriksaan yang belum dilakukan end-to-end
- `composer install` belum dijalankan pada Windows/Laragon pengguna.
- MySQL/Laragon runtime, HTTP server, login, upload PDF, dan alur verifikasi belum diuji pada komputer pengguna.
- `npm install`, Hardhat node, compile/deploy kontrak via Remix/MetaMask, transaksi register/revoke, dan validasi PDF belum diuji pada komputer pengguna.

Folder `vendor/` dan `node_modules/` sengaja tidak disertakan; dependency dibuat oleh Composer dan npm di komputer pengguna. Karena pemeriksaan runtime di mesin Windows pengguna belum dilakukan, jangan menganggap proyek sudah lulus uji end-to-end sebelum seluruh langkah pengujian dijalankan.
