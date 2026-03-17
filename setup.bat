@echo off
setlocal EnableDelayedExpansion

echo ============================================
echo   SETUP MAGAZZINO OFFICINA - Laravel 11
echo ============================================
echo.

REM Save base directory (cartella dove sta questo bat)
set "BASE_DIR=%~dp0"

REM Check composer
where composer >nul 2>&1
if %errorlevel% neq 0 (
    echo ERRORE: Composer non trovato.
    echo Installa Composer da https://getcomposer.org
    pause & exit /b 1
)

REM Check php
where php >nul 2>&1
if %errorlevel% neq 0 (
    echo ERRORE: PHP non trovato. Installa PHP 8.2+ e aggiungilo al PATH.
    pause & exit /b 1
)

REM Check node
where node >nul 2>&1
if %errorlevel% neq 0 (
    echo ERRORE: Node.js non trovato. Installa Node.js da https://nodejs.org
    pause & exit /b 1
)

REM Remove existing project if present
if exist "%BASE_DIR%magazzino-officina" (
    echo ATTENZIONE: La cartella magazzino-officina esiste gia'.
    set /p CONFIRM="Eliminare e ricreare? (s/n): "
    if /i "!CONFIRM!" neq "s" (
        echo Operazione annullata.
        pause & exit /b 0
    )
    echo Rimozione cartella esistente...
    rmdir /s /q "%BASE_DIR%magazzino-officina"
)

echo [1/7] Creazione progetto Laravel 11...
cd /d "%BASE_DIR%"
composer create-project laravel/laravel magazzino-officina --prefer-dist --no-interaction 2>&1
if %errorlevel% neq 0 (
    echo ERRORE: Installazione Laravel fallita.
    pause & exit /b 1
)

cd /d "%BASE_DIR%magazzino-officina"

echo [2/7] Configurazione .env (SQLite)...
copy ".env.example" ".env" >nul
php artisan key:generate --force --quiet

REM Configure SQLite
powershell -NoProfile -Command ^
    "(Get-Content '.env') -replace 'DB_CONNECTION=mysql', 'DB_CONNECTION=sqlite' | Set-Content '.env'"
powershell -NoProfile -Command ^
    "(Get-Content '.env') -replace 'DB_HOST=127.0.0.1', '#DB_HOST=127.0.0.1' | Set-Content '.env'"
powershell -NoProfile -Command ^
    "(Get-Content '.env') -replace 'DB_PORT=3306', '#DB_PORT=3306' | Set-Content '.env'"
powershell -NoProfile -Command ^
    "(Get-Content '.env') -replace 'DB_DATABASE=laravel', '#DB_DATABASE=laravel' | Set-Content '.env'"
powershell -NoProfile -Command ^
    "(Get-Content '.env') -replace 'DB_USERNAME=root', '#DB_USERNAME=root' | Set-Content '.env'"
powershell -NoProfile -Command ^
    "(Get-Content '.env') -replace 'DB_PASSWORD=', '#DB_PASSWORD=' | Set-Content '.env'"
powershell -NoProfile -Command ^
    "New-Item -ItemType File -Path 'database\database.sqlite' -Force | Out-Null"

echo [3/7] Installazione Laravel Breeze (Blade + Alpine.js)...
composer require laravel/breeze --dev --no-interaction --quiet
if %errorlevel% neq 0 (
    echo ERRORE: Installazione Breeze fallita.
    pause & exit /b 1
)
php artisan breeze:install blade --no-interaction --quiet
if %errorlevel% neq 0 (
    echo ERRORE: breeze:install fallito.
    pause & exit /b 1
)

echo [4/7] Applicazione file personalizzati...
xcopy /E /Y /Q "%BASE_DIR%patches\*" "%BASE_DIR%magazzino-officina\" >nul
if %errorlevel% neq 0 (
    echo ATTENZIONE: xcopy ha restituito errori. Controlla la cartella patches.
)

echo [5/7] Aggiornamento autoload Composer...
composer dump-autoload --quiet

echo [6/7] Installazione Node e build assets...
call npm install --silent
if %errorlevel% neq 0 (
    echo ATTENZIONE: npm install fallito. Esegui manualmente: npm install
)
call npm run build --silent
if %errorlevel% neq 0 (
    echo ATTENZIONE: npm run build fallito. Esegui manualmente: npm run build
)

echo [7/7] Migrazione database e seed...
php artisan migrate --seed --force
if %errorlevel% neq 0 (
    echo ERRORE: migrate --seed fallito. Verifica il database.
    pause & exit /b 1
)

echo.
echo ============================================
echo   SETUP COMPLETATO CON SUCCESSO!
echo ============================================
echo.
echo Credenziali di accesso:
echo   admin@officina.it       password: password  (admin)
echo   ufficio@officina.it     password: password  (ufficio)
echo   operatore1@officina.it  password: password  (operatore)
echo   operatore2@officina.it  password: password  (operatore)
echo.
echo Avvia il server con:
echo   cd magazzino-officina
echo   php artisan serve
echo.
echo Poi apri: http://localhost:8000
echo.
pause
