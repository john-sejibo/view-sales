@echo off
REM One-time setup for Windows (XAMPP / Laragon). Double-click or run: setup.bat
where php >nul 2>nul || (echo PHP is not installed or not in PATH & exit /b 1)
where composer >nul 2>nul || (echo Composer is not installed & exit /b 1)
call composer install --no-interaction
if not exist .env copy .env.example .env
php artisan key:generate --force
echo.
echo Open .env and set DB_PASSWORD, create the MySQL database (README.md step 3), then run:
echo     php artisan migrate --seed
echo     php artisan db:seed --class=DemoDataSeeder   (optional sample data)
echo     php artisan serve
