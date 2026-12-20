#!/usr/bin/env bash
# One-time setup for Linux / macOS / Kali. Run:  bash setup.sh
set -e
command -v php >/dev/null || { echo "PHP is not installed"; exit 1; }
command -v composer >/dev/null || { echo "Composer is not installed"; exit 1; }
php -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);' || { echo "PHP 8.2+ required"; exit 1; }

composer install --no-interaction
[ -f .env ] || cp .env.example .env
php artisan key:generate --force
echo
echo ">> Open .env and set DB_PASSWORD (and SEED_ADMIN_EMAIL / SEED_ADMIN_PASSWORD if you want your own admin)."
echo ">> Make sure the MySQL database exists (see README.md step 3), then run:"
echo "     php artisan migrate --seed"
echo "     php artisan db:seed --class=DemoDataSeeder   # optional sample data"
echo "     php artisan serve"
