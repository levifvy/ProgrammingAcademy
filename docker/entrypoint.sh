#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

export PORT="${PORT:-8080}"

mkdir -p \
    storage/framework/sessions \
    storage/framework/views \
    storage/framework/cache/data \
    storage/logs \
    storage/app/public \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache

rm -f /etc/nginx/sites-enabled/default
envsubst '${PORT}' < /etc/nginx/templates/default.conf.template > /etc/nginx/conf.d/default.conf

if [ ! -e public/storage ]; then
    rm -f public/storage
    php artisan storage:link || true
fi

if [ "${DB_CONNECTION:-}" = "mysql" ] && [ "${WAIT_FOR_DB:-true}" = "true" ]; then
    echo "Waiting for MySQL at ${DB_HOST:-db}:${DB_PORT:-3306}..."
    for i in $(seq 1 30); do
        if php -r '$c=@fsockopen(getenv("DB_HOST")?:"db",(int)(getenv("DB_PORT")?:3306),$e,$s,2); exit($c?0:1);'; then
            echo "MySQL is ready."
            break
        fi
        if [ "$i" -eq 30 ]; then
            echo "Timed out waiting for MySQL." >&2
            exit 1
        fi
        sleep 1
    done
fi

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    php artisan db:seed --force
fi

if [ "${APP_ENV:-local}" = "production" ]; then
    php artisan optimize
fi

exec "$@"
