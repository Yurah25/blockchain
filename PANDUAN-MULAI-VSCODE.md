# Mulai CertiChain - Laragon GUI + VS Code CMD

Panduan ini **tidak menggunakan Terminal Laragon**. Laragon dipakai dengan tombol GUI untuk mengaktifkan MySQL dan phpMyAdmin. Composer, PHP Spark, dan Hardhat dijalankan dari Terminal CMD di VS Code.

## 1. Pasang folder proyek

1. Tutup server PHP lama yang masih berjalan (Ctrl+C pada terminal VS Code yang menjalankannya).
2. Buka File Explorer ke `C:\laragon\www`.
3. Rename folder `CertiChain` lama menjadi `CertiChain_BACKUP_OLD` (jangan hapus).
4. Ekstrak ZIP baru ke `C:\laragon\www`. Pastikan hasil akhir `C:\laragon\www\CertiChain\composer.json` dan `C:\laragon\www\CertiChain\spark`.
5. VS Code → File → Open Folder → `C:\laragon\www\CertiChain`.

## 2. Nyalakan MySQL dari Laragon GUI

1. Buka Laragon.
2. Klik `Start All` (Apache tidak diperlukan jika memakai `php spark serve`).
3. Buka browser `http://localhost/phpmyadmin`.
4. Import `database\certichain_db.sql` jika database `certichain_db` belum ada. Jika sudah ada dan keempat tabel telah tersedia, lewati import.

## 3. Composer melalui VS Code CMD

1. VS Code → Terminal → New Terminal → pilih Command Prompt.
2. Jalankan:

```cmd
cd /d C:\laragon\www\CertiChain
php -v
composer --version
composer install
```

PHP harus 8.2+ dan Composer 2.0.14+. Composer akan membuat `vendor/` dan `composer.lock`. Bila `php` atau `composer` tidak dikenal, atur PATH Windows dari folder Laragon PHP/Composer; jangan pindah ke Terminal Laragon.

## 4. .env dan database

Paket sudah menyertakan `.env` lokal untuk MySQL default Laragon: user `root`, password kosong, database `certichain_db`, port `3306`. Sesuaikan apabila konfigurasi di komputermu berbeda.

## 5. Jalankan aplikasi dari VS Code CMD

```cmd
php spark cache:clear
php spark routes
php spark db:table users
php spark serve --host 127.0.0.1 --port 8081
```

Biarkan terminal server tetap terbuka. Buka `http://127.0.0.1:8081/` dan `http://127.0.0.1:8081/login`. Akun demo `admin@certichain.local` / `Admin123!`; ganti password setelah login pertama.

## 6. CSS & Intelephense

CSS harus ada di `public\assets\css\app.css` dan dipanggil dari `app\Views\layout.php`. Cek saat server hidup dengan `curl.exe -I http://127.0.0.1:8081/assets/css/app.css`; targetnya HTTP 200. Install extension PHP Intelephense, buka root proyek (bukan folder `app`), jalankan `composer install`, lalu Ctrl+Shift+P → `Intelephense: Clear Cache` → `Developer: Reload Window`.

## 7. Blockchain

Jalankan node Hardhat dari Terminal CMD kedua di VS Code sesuai `blockchain\DEPLOYMENT.md`. Node.js hanya menjadi node blockchain lokal; backend aplikasi tetap PHP.
