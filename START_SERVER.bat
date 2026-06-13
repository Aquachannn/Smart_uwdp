@echo off
setlocal enabledelayedexpansion

:: Color codes
set RED=[91m
set GREEN=[92m
set YELLOW=[93m
set BLUE=[94m
set RESET=[0m

echo.
echo %BLUE%========================================%RESET%
echo %BLUE%   SISTEM ABSEN - SETUP QUICK START%RESET%
echo %BLUE%========================================%RESET%
echo.

:: Check if Node.js is installed
where node >nul 2>nul
if %errorlevel% neq 0 (
    echo %RED%[ERROR] Node.js tidak terinstall!%RESET%
    echo Silakan download dari: https://nodejs.org/
    pause
    exit /b 1
)

:: Check if PHP is installed
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo %RED%[ERROR] PHP tidak terinstall!%RESET%
    echo Silakan download dari: https://www.php.net/downloads
    pause
    exit /b 1
)

echo %GREEN%[✓] Node.js terdeteksi%RESET%
echo %GREEN%[✓] PHP terdeteksi%RESET%
echo.

:: Check if database exists
if not exist "php-source\absen_mahasiswa.db" (
    echo %YELLOW%[INFO] Database tidak ditemukan. Membuat database baru...%RESET%
    cd php-source
    php initialize_db.php
    if %errorlevel% neq 0 (
        echo %RED%[ERROR] Gagal membuat database!%RESET%
        pause
        exit /b 1
    )
    cd ..
    echo %GREEN%[✓] Database berhasil dibuat%RESET%
)

echo.
echo %BLUE%Pilih cara menjalankan sistem:%RESET%
echo.
echo 1 - Mode Standar (Frontend + Backend terpisah)
echo 2 - Mode Web Server (Port 3000)
echo 3 - Hanya Backend (PHP Server saja)
echo 4 - Hanya Frontend (Vite React saja)
echo.

set /p choice="Pilih opsi (1-4): "

if "%choice%"=="1" (
    call :run_standard_mode
) else if "%choice%"=="2" (
    call :run_webserver_mode
) else if "%choice%"=="3" (
    call :run_backend_only
) else if "%choice%"=="4" (
    call :run_frontend_only
) else (
    echo %RED%Pilihan tidak valid!%RESET%
    pause
    exit /b 1
)

exit /b 0

:run_standard_mode
echo.
echo %BLUE%Mode: Frontend + Backend Terpisah%RESET%
echo %YELLOW%Akan membuka 2 terminal: satu untuk frontend, satu untuk backend%RESET%
echo.
echo Tekan Enter untuk melanjutkan...
pause

start cmd /k "npm run dev"
timeout /t 3 /nobreak
cd php-source
start cmd /k "php -S 0.0.0.0:8000"
cd ..

echo.
echo %GREEN%[✓] Frontend berjalan di: http://localhost:3000%RESET%
echo %GREEN%[✓] Backend berjalan di: http://localhost:8000%RESET%
echo.
echo %YELLOW%Akses dari device lain:%RESET%
echo Ganti "localhost" dengan IP komputer Anda
echo Contoh: http://192.168.1.100:3000
echo.
echo Cari IP dengan: ipconfig (lihat IPv4 Address)
exit /b 0

:run_webserver_mode
echo.
echo %BLUE%Mode: Web Server (Single Port)%RESET%
echo Kedua frontend dan backend akan berjalan di satu port
echo.

npm run dev

exit /b 0

:run_backend_only
echo.
echo %BLUE%Mode: Backend Saja (PHP Server)%RESET%
echo.
cd php-source
php -S 0.0.0.0:8000
cd ..

exit /b 0

:run_frontend_only
echo.
echo %BLUE%Mode: Frontend Saja (Vite React)%RESET%
echo.

npm run dev

exit /b 0
