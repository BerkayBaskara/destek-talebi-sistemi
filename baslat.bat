@echo off
setlocal
cd /d "%~dp0"
title Destek Talebi Sistemi
rem ---------------------------------------------------------------
rem  Destek Talebi Sistemi - Windows baslatici (WAMP / XAMPP)
rem  1) PHP'yi bulur  2) veritabani portunu bulur (3306/3307/3308)
rem  3) veritabani bossa kurar  4) sunucuyu baslatip tarayiciyi acar
rem  Veritabanini sifirdan kurmak icin:  baslat.bat sifirla
rem  Elle ayar:  set PHP=C:\...\php.exe   set DB_PORT=3307
rem ---------------------------------------------------------------

if defined PHP goto php_check
for /d %%D in ("C:\wamp64\bin\php\php8*" "C:\wamp\bin\php\php8*") do if exist "%%~D\php.exe" set "PHP=%%~D\php.exe"
if not defined PHP if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
if not defined PHP (
  where php >nul 2>nul && set "PHP=php"
)
if not defined PHP (
  echo PHP bulunamadi. WAMP kurulu mu? C:\wamp64\bin\php klasorune bakin.
  echo Elle vermek icin:  set PHP=C:\wamp64\bin\php\php8.x.x\php.exe  ve tekrar baslat.bat
  pause
  exit /b 1
)

:php_check
echo Kullanilan PHP: %PHP%
"%PHP%" -r "exit(PHP_VERSION_ID >= 80200 ? 0 : 1);"
if errorlevel 1 (
  echo Bu PHP surumu eski. PHP 8.2 veya ustu gerekir.
  pause
  exit /b 1
)

echo.
echo === Veritabani sunucusu araniyor ===
set "PORT="
set "DURUM="
set "SURUM="
for /f "usebackq tokens=1-4" %%A in (`"%PHP%" bin\baglanti-bul.php`) do if "%%A"=="BAGLANTI" (
  set "PORT=%%B"
  set "DURUM=%%C"
  set "SURUM=%%D"
)
if not defined PORT (
  echo.
  echo Veritabanina baglanilamadi. WAMP simgesi yesil mi? MySQL / MariaDB calisiyor mu?
  echo Kullanici root ve sifresiz olmali. Port farkliysa:  set DB_PORT=port  ve tekrar baslat.bat
  pause
  exit /b 1
)
set "DB_PORT=%PORT%"
echo Bulundu: port %PORT% (%SURUM%)

if /i "%~1"=="sifirla" set "DURUM=bos"
if /i "%DURUM%"=="bos" (
  echo.
  echo === Veritabani kuruluyor: schema.sql + seed.sql ===
  "%PHP%" bin\kur.php
  if errorlevel 1 (
    echo Kurulum hata verdi. Yukaridaki mesaji kontrol edin.
    pause
    exit /b 1
  )
) else (
  echo Veritabani zaten kurulu, mevcut veri korunuyor.
  echo Sifirdan kurmak icin:  baslat.bat sifirla
)

echo.
echo === Uygulama basliyor: http://localhost:8000 ===
echo Giris: Y000001 / Destek2026!   (kapatmak icin bu pencerede Ctrl+C)
start "" powershell -NoProfile -Command "Start-Sleep 3; Start-Process 'http://localhost:8000'"
"%PHP%" -d upload_max_filesize=50M -d post_max_size=160M -S localhost:8000 -t public public/index.php
echo.
echo Sunucu durdu. Port 8000 baska bir program tarafindan kullaniliyor olabilir.
pause
