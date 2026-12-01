@echo off
setlocal
cd /d "%~dp0"
echo ========================================
echo CertiChain - quick source check
echo ========================================
where php >nul 2>nul || (echo PHP tidak dikenal di PATH CMD ini.& exit /b 1)
where composer >nul 2>nul || (echo Composer tidak dikenal di PATH CMD ini.& exit /b 1)
if not exist vendor\autoload.php (echo vendor belum ada. Jalankan composer install dahulu.) else (echo [OK] vendor ditemukan.)
for %%F in (app\Config\App.php app\Config\Paths.php app\Config\Routes.php app\Controllers\Auth.php app\Views\layout.php public\index.php) do (
  if not exist "%%F" (echo [ERROR] File hilang: %%F& exit /b 1)
  php -l "%%F" || exit /b 1
)
if not exist public\assets\css\app.css (echo [ERROR] CSS tidak ditemukan.& exit /b 1)
if not exist blockchain\CertificateRegistry.sol (echo [ERROR] Smart contract tidak ditemukan.& exit /b 1)
echo [OK] Source utama lengkap. Uji HTTP dan blockchain dilakukan setelah service berjalan.
