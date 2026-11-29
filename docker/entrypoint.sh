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

DB_DRIVER="${DB_CONNECTION:-mysql}"
SQLITE_PATH=""

# SQLite: ensure the database file exists and is writable by PHP-FPM
if [ "$DB_DRIVER" = "sqlite" ]; then
    SQLITE_PATH="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ "$SQLITE_PATH" != ":memory:" ]; then
        mkdir -p "$(dirname "$SQLITE_PATH")"
        touch "$SQLITE_PATH"
        chown -R www-data:www-data "$(dirname "$SQLITE_PATH")"
    else
        SQLITE_PATH=""
    fi
fi

# MySQL / PostgreSQL: wait until the database host accepts TCP connections
if { [ "$DB_DRIVER" = "mysql" ] || [ "$DB_DRIVER" = "pgsql" ]; } && [ "${WAIT_FOR_DB:-true}" = "true" ]; then
    DB_TARGET="$(php -r '
        $driver = getenv("DB_CONNECTION") ?: "mysql";
        $host = getenv("DB_HOST") ?: "";
        $port = getenv("DB_PORT") ?: "";
        $url = getenv("DATABASE_URL") ?: "";
        if ($url !== "") {
            $parts = parse_url($url) ?: [];
            if ($host === "" && !empty($parts["host"])) { $host = $parts["host"]; }
            if ($port === "" && !empty($parts["port"])) { $port = (string) $parts["port"]; }
        }
        if ($port === "") { $port = $driver === "pgsql" ? "5432" : "3306"; }
        echo $host === "" ? "" : $host . " " . $port;
    ')"

    if [ -n "$DB_TARGET" ]; then
        read -r WAIT_HOST WAIT_PORT <<< "$DB_TARGET"
        echo "Waiting for ${DB_DRIVER} at ${WAIT_HOST}:${WAIT_PORT}..."
        for i in $(seq 1 30); do
            if WAIT_HOST="$WAIT_HOST" WAIT_PORT="$WAIT_PORT" php -r '$c=@fsockopen(getenv("WAIT_HOST"),(int)getenv("WAIT_PORT"),$e,$s,2); exit($c?0:1);'; then
                echo "Database is ready."
                break
            fi
            if [ "$i" -eq 30 ]; then
                echo "Timed out waiting for database." >&2
                exit 1
            fi
            sleep 1
        done
    fi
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

# Files created above as root must stay writable by PHP-FPM (www-data)
chown -R www-data:www-data storage bootstrap/cache
if [ -n "$SQLITE_PATH" ]; then
    chown www-data:www-data "$SQLITE_PATH"
fi

exec "$@"
