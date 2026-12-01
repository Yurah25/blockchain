# Panduan Instalasi CertiChain

Gunakan `../PANDUAN-LARAGON-VSCODE.md` untuk instruksi langkah demi langkah yang terbaru. Panduan tersebut sengaja tidak memakai Terminal Laragon: Laragon hanya dijalankan melalui GUI, sedangkan Composer/PHP/Hardhat dijalankan dari CMD terintegrasi VS Code.

## Persyaratan

- PHP 8.2+ (uji komputer saat ini: 8.3.33).
- Composer 2.0.14+ (uji komputer saat ini: 2.10.2).
- Ekstensi PHP `intl`, `mbstring`, `mysqli`, `fileinfo`, `openssl`, `session`.
- MySQL/MariaDB dari Laragon.
- Node.js 22.13.0+ hanya untuk Hardhat 3 local node.

## Struktur paket

Paket berisi seluruh struktur project CodeIgniter, termasuk `composer.json`, `spark`, `public/index.php`, `app/Config/Paths.php`, Controllers, Models, Views, CSS, SQL, dan smart contract. Folder `vendor/` dan `node_modules/` tidak dibundel; Composer/npm membuatnya dari sumber paket resmi.

## Catatan keamanan

Akun admin demo hanya untuk localhost dan harus segera diganti. PDF disimpan di `writable/uploads/certificates` (di luar public). Blockchain lokal hanya demonstrasi dan tidak boleh diekspos ke internet.
