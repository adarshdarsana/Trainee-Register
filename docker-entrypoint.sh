#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

if [ -f /etc/secrets/ca.pem ]; then
    cp /etc/secrets/ca.pem /var/www/html/storage/ca.pem
    chown www-data:www-data /var/www/html/storage/ca.pem
    chmod 600 /var/www/html/storage/ca.pem
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

exec apache2-foreground