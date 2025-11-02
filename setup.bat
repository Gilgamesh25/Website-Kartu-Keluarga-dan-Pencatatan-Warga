@echo off
echo ========================================
echo Setup Aplikasi Manajemen Data Keluarga
echo ========================================
echo.

echo Menjalankan composer install...
call composer install

echo.
echo ========================================
echo Mengikuti instruksi berikut:
echo 1. Buka phpMyAdmin (http://localhost/phpmyadmin)
echo 2. Buat database baru dengan nama 'laravel' atau sesuai .env
echo 3. Import file database/setup.sql
echo 4. Atau jalankan: php artisan migrate
echo ========================================
echo.

echo Menjalankan migration...
php artisan migrate

if %errorlevel% neq 0 (
    echo.
    echo Error dalam migration. Silakan import database/setup.sql secara manual di phpMyAdmin
) else (
    echo.
    echo Sukses! Sekarang jalankan: php artisan serve
)

pause


