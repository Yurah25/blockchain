# CertiChain - Laragon Complete v2

Proyek lengkap sistem verifikasi keaslian sertifikat digital menggunakan PHP CodeIgniter 4.7.6, MySQL, SHA-256, Solidity, dan Hardhat 3 local EVM.

## Ini ZIP baru yang lengkap

Paket ini bukan overlay yang harus digabung dengan kerangka lain. Isinya memuat `composer.json`, `spark`, `public/index.php`, `app/Config/Paths.php`, seluruh source aplikasi, CSS, SQL, smart contract, laporan, dan slide. Folder `vendor/` serta `node_modules/` tidak disertakan; keduanya dibuat oleh Composer/npm pada komputer pengguna sesuai praktik standar.

## Mulai cepat (tanpa Terminal Laragon)

1. Rename folder lama `C:\laragon\www\CertiChain` menjadi `CertiChain_BACKUP_OLD` melalui File Explorer.
2. Extract ZIP ini langsung ke `C:\laragon\www`, sehingga menjadi `C:\laragon\www\CertiChain`.
3. Buka folder itu di VS Code.
4. Nyalakan MySQL melalui Laragon GUI (`Start All`). Import SQL melalui phpMyAdmin bila database belum ada.
5. Buka Terminal → New Terminal → Command Prompt di VS Code, jalankan `composer install`.
6. Jalankan `php spark serve --host 127.0.0.1 --port 8081` dari CMD VS Code.
7. Buka `http://127.0.0.1:8081/`.
8. Setelah website stabil, jalankan Hardhat dari terminal VS Code kedua sesuai `blockchain/DEPLOYMENT.md`.

Panduan lengkap ada di `PANDUAN-LARAGON-VSCODE.md`.

## Akun demo lokal

Email: `admin@certichain.local`  
Password: `Admin123!`

Ganti password setelah login pertama. Jangan gunakan kredensial demo pada sistem publik.

## Alur verifikasi

1. PHP mengunggah dan menyimpan PDF di `writable/uploads/certificates` (di luar document root).
2. PHP menghitung SHA-256 file dan kode sertifikat.
3. Smart contract menyimpan relasi hash kode dan hash dokumen, status revoke, issuer, dan waktu.
4. Saat verifikasi, PHP mengambil hash acuan langsung dari blockchain dan membandingkan hash PDF yang dikirim.
5. File yang berubah menghasilkan `MODIFIED`; sertifikat dicabut menghasilkan `REVOKED`; chain yang tidak tersedia menghasilkan `CHAIN ERROR`, bukan `VALID`.

## Pengujian yang belum dapat diklaim selesai

Paket telah diperiksa secara statis, tetapi Composer install, MySQL runtime, HTTP, Hardhat node, deployment Remix, dan transaksi akhir masih perlu dijalankan pada komputer pengguna. Video tidak dibuat palsu; tautan video hanya diisi setelah pengguna merekam demonstrasi nyata.
