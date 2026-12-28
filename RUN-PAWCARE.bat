@echo off
setlocal
cd /d "%~dp0"
where php >nul 2>&1 || (echo PHP not found. Open Laragon terminal or add PHP to PATH. & pause & exit /b 1)
php -r "exit(PHP_VERSION_ID >= 80300 && extension_loaded('pdo_mysql') && extension_loaded('mbstring') && extension_loaded('dom') ? 0 : 1);" || (echo PHP 8.3+ with pdo_mysql, mbstring and dom is required. & pause & exit /b 1)
if not exist vendor\autoload.php (
 call composer install --no-interaction --prefer-dist
 if errorlevel 1 goto fail
)
if not exist .env copy .env.example .env >nul
findstr /b /c:"APP_KEY=base64:" .env >nul || (
 php artisan key:generate --force
 if errorlevel 1 goto fail
)
php artisan config:clear || goto fail
php artisan pawcare:prepare || goto fail
php artisan migrate --force --no-interaction || goto fail
php artisan db:seed --force || goto fail
echo Open http://127.0.0.1:8001 in your browser. Keep this window open.
php artisan serve --host=127.0.0.1 --port=8001
exit /b
:fail
echo Setup failed. Check the error above. Make sure Laragon MySQL is running.
pause
exit /b 1
