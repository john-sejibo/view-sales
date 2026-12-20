#!/bin/sh
set -e
cd /var/www/html

if [ -z "$APP_KEY" ]; then
  echo "APP_KEY is missing. Generate one with: php artisan key:generate --show"
  exit 1
fi

php artisan package:discover --ansi || true
php artisan migrate --force
php artisan app:install            # creates the first admin only when there are no users yet
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
