@echo off
setlocal
title Nobatino - Local Server
cd /d "%~dp0"

rem ---- 1) Find PHP (portable copy first, then system PHP) ----
set "PHP="
if exist "%~dp0..\.tools\php\php.exe" set "PHP=%~dp0..\.tools\php\php.exe"
if exist "%~dp0.tools\php\php.exe" set "PHP=%~dp0.tools\php\php.exe"
if "%PHP%"=="" (
  where php >nul 2>nul
  if %errorlevel%==0 set "PHP=php"
)
if "%PHP%"=="" (
  echo [ERROR] PHP 8.2+ was not found.
  echo Install XAMPP ^(https://www.apachefriends.org^) or put the portable "php" folder in ".tools\php".
  pause
  exit /b 1
)

rem ---- 2) First run: create .env + SQLite database + demo data ----
if not exist ".env" (
  copy ".env.example" ".env" >nul
  powershell -NoProfile -Command "(Get-Content .env) -replace '^DB_CONNECTION=.*','DB_CONNECTION=sqlite' -replace '^APP_URL=.*','APP_URL=http://127.0.0.1:8000' | Set-Content .env"
  "%PHP%" artisan key:generate --force
  if not exist "database\database.sqlite" type nul > "database\database.sqlite"
  "%PHP%" artisan migrate --force --seed
) else (
  powershell -NoProfile -Command "$c = Get-Content .env; if ($c -match '^APP_URL=https?://[^\s]*trycloudflare\.com') { $c -replace '^APP_URL=.*','APP_URL=http://127.0.0.1:8000' | Set-Content .env }"
  "%PHP%" artisan migrate --force >nul 2>nul
)

rem ---- 3) Start the site and open the browser ----
echo.
echo  Nobatino is running at  http://127.0.0.1:8000   (close this window to stop)
echo.
start "" "http://127.0.0.1:8000"
"%PHP%" artisan serve --host=127.0.0.1 --port=8000
