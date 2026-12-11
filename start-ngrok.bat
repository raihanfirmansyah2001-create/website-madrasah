@echo off
setlocal enabledelayedexpansion
title Ngrok Tunnel - Madrasah Al-Hikmah

echo ========================================================
echo   MADRASAH AL-HIKMAH - NGROK PUBLIC TUNNEL (LARAGON)
echo ========================================================
echo.

set "NGROK_BIN=C:\laragon\bin\ngrok\ngrok.exe"
if not exist "%NGROK_BIN%" (
    where ngrok >nul 2>&1
    if errorlevel 1 (
        echo [ERROR] ngrok.exe tidak ditemukan di C:\laragon\bin\ngrok\ngrok.exe maupun PATH.
        echo Unduh dari https://ngrok.com/download atau gunakan Laragon.
        pause
        exit /b 1
    )
    set "NGROK_BIN=ngrok"
)

echo [1/3] Memeriksa konfigurasi authtoken ngrok...
"%NGROK_BIN%" config check >nul 2>&1
if errorlevel 1 (
    echo.
    echo [INFO] Authtoken ngrok belum terpasang di komputer ini.
    echo        Ngrok v3 membutuhkan akun gratis untuk mendapatkan authtoken.
    echo.
    echo   1. Buka: https://dashboard.ngrok.com/get-started/your-authtoken
    echo   2. Login / daftar gratis (bisa pakai akun Google)
    echo   3. Salin token Anda, lalu tempel di bawah ini:
    echo.
    set /p "NGROK_TOKEN=Tempel Ngrok Authtoken: "
    if "!NGROK_TOKEN!"=="" (
        echo [BATAL] Authtoken kosong. Jalankan ulang script ini setelah Anda menyalin token.
        pause
        exit /b 1
    )
    "%NGROK_BIN%" config add-authtoken "!NGROK_TOKEN!"
    if errorlevel 1 (
        echo [ERROR] Gagal menyimpan authtoken ngrok.
        pause
        exit /b 1
    )
    echo [OK] Authtoken berhasil disimpan!
    echo.
)

echo [2/3] Memeriksa server Apache Laragon di port 80...
powershell -NoProfile -Command "try { $c = New-Object System.Net.Sockets.TcpClient('127.0.0.1', 80); $c.Close(); exit 0 } catch { exit 1 }"
if errorlevel 1 (
    echo [WARNING] Apache di port 80 belum aktif!
    echo           Buka Laragon lalu klik tombol "Start All" terlebih dahulu.
    pause
    exit /b 1
)
echo [OK] Laragon Apache aktif di port 80.
echo.

echo [3/3] Membuka tunnel ngrok untuk website-madrasah.test...
echo       - Bagikan URL HTTPS (Forwarding) yang muncul di layar ngrok.
echo       - Inspector lokal: http://127.0.0.1:4040
echo       - Tekan Ctrl+C untuk mematikan tunnel.
echo.
"%NGROK_BIN%" http 127.0.0.1:80 --host-header=website-madrasah.test
pause
