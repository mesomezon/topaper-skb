#!/bin/sh
set -eu

cd /var/www/html

if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

port="${PORT:-10000}"
sed "s/__PORT__/${port}/" /etc/nginx/sites-available/default > /tmp/nginx.conf
mv /tmp/nginx.conf /etc/nginx/sites-available/default

php artisan package:discover --ansi
php artisan config:cache
php artisan view:cache
php artisan migrate --force
php artisan demo:seed-if-empty

php-fpm -D
exec nginx -g 'daemon off;'
