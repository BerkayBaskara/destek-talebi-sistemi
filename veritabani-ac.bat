@echo off
setlocal
cd /d "%~dp0"
rem destek_talebi veritabanini gormek icin WAMP ana sayfasini acar.
rem Hangi sunucu ve port kullanildigini da yazar (phpMyAdmin girisinde secmek icin).

if not defined PHP for /d %%D in ("C:\wamp64\bin\php\php8*" "C:\wamp\bin\php\php8*") do if exist "%%~D\php.exe" set "PHP=%%~D\php.exe"
if not defined PHP if exist "C:\xampp\php\php.exe" set "PHP=C:\xampp\php\php.exe"
if not defined PHP set "PHP=php"

set "PORT="
for /f "usebackq tokens=1-4" %%A in (`"%PHP%" bin\baglanti-bul.php`) do if "%%A"=="BAGLANTI" (
  set "PORT=%%B"
  set "SURUM=%%D"
)

start "" "http://localhost/"
echo WAMP ana sayfasi acildi. "Your Aliases" altindaki phpmyadmin baglantisina tiklayin.
echo Giris: kullanici adi root, parola bos.
if defined PORT (
  echo Proje veritabani: destek_talebi  -  port %PORT%  -  %SURUM%
  echo phpMyAdmin girisinde sunucu secimi varsa bu porttaki sunucuyu secin
  echo ^(surumde MariaDB yaziyorsa MariaDB, yazmiyorsa MySQL^).
) else (
  echo Veritabani sunucusu bulunamadi; once baslat.bat ile kurulumu yapin.
)
pause
