#!/bin/bash
set -e

chown -R 1000:1000 /var/www/html
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache

composer install --no-interaction --optimize-autoloader --no-dev

php artisan migrate --force --no-interaction
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

if [ -d "/etc/supervisor/conf.d" ]; then
    if ps aux | grep -q "[p]hp-fpm"; then
        echo "PHP-FPM is already running, skipping supervisor startup"
    else
        /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf &
    fi
fi

exec "$@"