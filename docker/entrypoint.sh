#!/usr/bin/env bash
set -e

cd /var/www/html

# Adapt Apache port for Render/Railway/Cloud Run ($PORT)
if [ -n "${PORT}" ]; then
    sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -ri "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf
fi

# Ensure .env exists for artisan commands if env vars are injected directly
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Default to SQLite in container if no external DB host/url is provided
if [ -z "${DB_HOST}" ] && [ -z "${DATABASE_URL}" ] && [ -z "${MYSQL_URL}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ "${DB_CONNECTION}" = "sqlite" ] && [ ! -f "${DB_DATABASE}" ]; then
        touch "${DB_DATABASE}"
    fi
fi

# Generate APP_KEY if missing
if [ -z "${APP_KEY}" ]; then
    php artisan key:generate --force --no-interaction
fi

mkdir -p storage/app/public/hewan storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache database

rm -rf public/storage
php artisan storage:link --force || true

php artisan migrate --force --no-interaction

# Seed initial admin & sample pet data if users table is empty
USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\User::count();" 2>/dev/null || echo "0")
if [ "${USER_COUNT}" = "0" ]; then
    php artisan db:seed --force --no-interaction
fi

php artisan route:cache || true
php artisan view:cache || true

exec "$@"
