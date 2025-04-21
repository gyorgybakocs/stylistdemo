#!/bin/bash
set -e

composer create-project --prefer-dist laravel/laravel .

[ -f .env ] || cp .env.example .env

patch_laravel_env.sh  main
patch_laravel_env.sh  db
patch_laravel_env.sh user
patch_laravel_env.sh log

php artisan config:clear
php artisan key:generate
php artisan storage:link
php artisan route:clear

echo "Copy predefined files for Laravel 12..."
cp -r /src/* .
echo "Copying completed for Laravel 12."

create_test_user.sh

mkdir -p /var/www/html/storage/logs/file

chown -R 1000:1000 /var/www/html
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache

if [ -d "/etc/supervisor/conf.d" ]; then
    if ps aux | grep -q "[p]hp-fpm"; then
        echo "PHP-FPM is already running, skipping supervisor startup"
    else
        /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf &
    fi
fi

exec "$@"