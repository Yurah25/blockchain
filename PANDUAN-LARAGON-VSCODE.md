# Panduan Utama CertiChain - Laragon GUI + VS Code CMD

Panduan ini sengaja **tidak memakai Terminal Laragon**. Laragon dipakai lewat antarmuka GUI untuk menyalakan MySQL dan membuka phpMyAdmin. Perintah Composer, PHP, dan Hardhat dijalankan dari Terminal CMD terintegrasi VS Code.

## A. Hal yang perlu diketahui sebelum mulai

Paket ZIP ini adalah proyek lengkap, bukan potongan folder yang harus digabung dengan kerangka lain. Paket memuat `composer.json`, `spark`, `public/index.php`, `app/Config/Paths.php`, Controller, Model, View, CSS, SQL, smart contract, laporan, dan slide.

Folder `vendor/` serta `node_modules/` tidak disertakan karena dibuat oleh Composer dan npm di komputer masing-masing. Ini praktik normal agar ZIP tidak membawa dependensi vendor yang besar atau terikat lingkungan.

## B. Siapkan folder baru tanpa mencampur versi lama

1. Tutup server CertiChain lama jika sedang berjalan. Pada terminal VS Code yang menjalankan server, tekan `Ctrl+C`.
2. Buka File Explorer → `C:\laragon\www`.
3. Jika folder `CertiChain` lama ada, rename menjadi `CertiChain_BACKUP_OLD`. Jangan dihapus.
4. Ekstrak `CertiChain_Laragon_Complete.zip` langsung ke `C:\laragon\www`.
5. Hasil akhirnya harus:

```text
C:\laragon\www\CertiChain\composer.json
C:\laragon\www\CertiChain\spark
C:\laragon\www\CertiChain\app\
C:\laragon\www\CertiChain\public\
C:\laragon\www\CertiChain\blockchain\
```

Jangan sampai menjadi `C:\laragon\www\CertiChain_Laragon_Complete\CertiChain` atau `C:\laragon\www\CertiChain\CertiChain`.

## C. Buka folder yang benar di VS Code

1. Buka VS Code.
2. Pilih `File → Open Folder`.
3. Pilih `C:\laragon\www\CertiChain`.
4. Pilih Trust jika VS Code menanyakan Workspace Trust.
5. Pastikan panel Explorer memperlihatkan `composer.json`, `spark`, `app`, `public`, `database`, `blockchain`, dan `documentation`.

## D. Nyalakan MySQL melalui Laragon GUI (bukan terminal)

1. Buka aplikasi Laragon.
2. Klik tombol `Start All`.
3. Pastikan MySQL aktif. Apache tidak wajib untuk cara menjalankan yang dijelaskan di bawah.
4. Buka browser ke `http://localhost/phpmyadmin`.
5. Login dengan kredensial MySQL Laragon. Instalasi default sering memakai `root` dengan password kosong; jika kamu pernah menggantinya, gunakan password yang kamu buat sendiri.

## E. Import database melalui phpMyAdmin

1. Di phpMyAdmin, buka tab `Import`.
2. Klik `Choose File`.
3. Pilih `C:\laragon\www\CertiChain\database\certichain_db.sql`.
4. Pastikan format `SQL`, lalu klik `Go`/`Import`.
5. Pastikan database `certichain_db` memiliki tabel `users`, `certificates`, `blockchain_transactions`, dan `verification_logs`.

Jika database `certichain_db` dari percobaan sebelumnya sudah ada dan keempat tabelnya sudah lengkap, kamu boleh melewati import. SQL paket tidak menghapus tabel atau data lama.

## F. Jalankan Composer dari VS Code CMD

1. Di VS Code pilih `Terminal → New Terminal`.
2. Dari menu dropdown profil terminal, pilih `Command Prompt` (CMD), bukan Terminal Laragon dan bukan PowerShell.
3. Jalankan:

```cmd
cd /d C:\laragon\www\CertiChain
php -v
composer --version
```

PHP minimal 8.2 dan Composer minimal 2.0.14. Komputer pengguna sebelumnya sudah terdeteksi memakai PHP 8.3.33 dan Composer 2.10.2.

4. Install framework dan dependensi:

```cmd
composer install
```

Tunggu sampai selesai. Composer membuat folder `vendor` dan file `composer.lock`. Paket mengunci CodeIgniter pada versi 4.7.6 agar hasilnya konsisten dengan konfigurasi `permittedURIChars` yang sudah disertakan.

### Bila `php` atau `composer` tidak dikenal di CMD VS Code

Jangan berpindah ke Terminal Laragon. Buka File Explorer ke `C:\laragon\bin\php`, lihat nama folder versi PHP yang kamu pakai (misalnya folder PHP 8.3.33), lalu tambahkan folder itu ke PATH Windows atau gunakan perintah `set PATH=...;%PATH%` di CMD VS Code untuk sesi tersebut. Lokasi Composer dapat diperiksa melalui instalasi Composer Windows. Nama folder bisa berbeda antar komputer.

## G. Periksa konfigurasi `.env`

Paket menyertakan `.env` untuk default Laragon lokal. Buka file `.env` di root proyek dan pastikan:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://127.0.0.1:8081/'
database.default.hostname = 127.0.0.1
database.default.database = certichain_db
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
BLOCKCHAIN_RPC_URL = 'http://127.0.0.1:8545'
BLOCKCHAIN_CONTRACT_ADDRESS = ''
BLOCKCHAIN_FROM_ADDRESS = ''
```

Sesuaikan user/password/port MySQL jika konfigurasi lokal berbeda. Alamat kontrak dibiarkan kosong sampai smart contract berhasil di-deploy.

## H. Jalankan aplikasi PHP dari VS Code CMD

Di CMD VS Code, pastikan direktori root proyek:

```cmd
cd /d C:\laragon\www\CertiChain
php spark cache:clear
php spark routes
php spark db:table users
php spark serve --host 127.0.0.1 --port 8081
```

Biarkan terminal server tersebut tetap terbuka. Jangan tekan `Ctrl+C` saat menguji halaman browser.

Buka browser:

- Halaman verifikasi: `http://127.0.0.1:8081/`
- Halaman login: `http://127.0.0.1:8081/login`
- Pemeriksaan blockchain: `http://127.0.0.1:8081/health`

Akun demo lokal:

- Email: `admin@certichain.local`
- Password: `Admin123!`

Ganti password setelah login pertama. Blockchain belum aktif pada tahap ini, jadi dashboard dapat menampilkan status belum terhubung dan `/health` dapat mengembalikan 503. Itu normal sampai Hardhat berjalan dan kontrak di-deploy.

Jika port 8081 juga tidak tersedia di komputer, gunakan port 8082 dan ubah `app.baseURL` di `.env` menjadi `http://127.0.0.1:8082/`.

## I. Periksa apakah CSS benar-benar dilayani

Biarkan server PHP tetap hidup. Buka Terminal CMD kedua di VS Code dan jalankan:

```cmd
curl.exe -I http://127.0.0.1:8081/assets/css/app.css
```

Hasil yang diharapkan `HTTP/1.1 200 OK`. Jika kamu membuka URL CSS secara langsung dan browser menampilkan kode CSS, itu normal. Kembali ke halaman utama dan tekan `Ctrl+F5`.

CSS harus berada di `public\assets\css\app.css`. Link CSS berada di `app\Views\layout.php`.

## J. Bersihkan diagnostic Undefined di VS Code

1. Pasang extension `PHP Intelephense` (Ben Mewburn).
2. Pastikan workspace adalah root proyek `C:\laragon\www\CertiChain`, bukan folder Downloads atau hanya `app`.
3. Pastikan `composer install` sudah membuat `vendor`.
4. Tekan `Ctrl+Shift+P` → pilih `Intelephense: Clear Cache`.
5. Tekan `Ctrl+Shift+P` → pilih `Developer: Reload Window`.
6. Helper seperti `base_url()`, `site_url()`, `csrf_field()`, `session()`, dan `esc()` disediakan CodeIgniter. Jika masih ada diagnostic, lihat pesan dan file spesifik di Problems; jangan mematikan semua pemeriksaan.

## K. Jalankan blockchain (setelah website stabil)

Node Hardhat dijalankan dari Terminal CMD kedua di VS Code, bukan Terminal Laragon. Ikuti `blockchain\DEPLOYMENT.md`. Node.js hanya mengoperasikan jaringan EVM lokal, sedangkan semua logic backend aplikasi tetap PHP.

## L. Troubleshooting singkat

- `vendor/autoload.php` tidak ditemukan: jalankan `composer install` dari root proyek.
- Error `permittedURIChars`: pastikan file `app/Config/App.php` dari ZIP baru yang digunakan.
- `Access denied for user root`: cocokkan konfigurasi database pada `.env` dengan MySQL Laragon.
- Tabel tidak ditemukan: import SQL melalui phpMyAdmin.
- Port 8081 tidak bisa dipakai: gunakan 8082 dan samakan `app.baseURL`.
- CSS 404: pastikan `public/assets/css/app.css` ada dan server masih hidup.
- `CHAIN ERROR`: normal sebelum Hardhat dan kontrak tersedia. Sistem tidak boleh menyebut sertifikat valid jika chain tidak dapat dibaca.

## M. Batasan demo

Hardhat lokal bersifat sementara. Saat node dihentikan/direstart, state transaksi dan kontrak lokal lama tidak tersedia. Deploy ulang kontrak, perbarui `.env`, dan buat data demonstrasi baru. Jangan mengekspos RPC port 8545 ke jaringan publik. Untuk produksi, dibutuhkan pengelolaan kunci, HTTPS, otorisasi, rate limit, backup, monitoring, serta audit smart contract.
