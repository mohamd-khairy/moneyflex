#!/bin/sh
set -e

cd /var/www/html

# Laravel needs a .env for the application key. Everything else can come from
# the container environment, which takes precedence over the file.
if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

# Compose only starts this container once MySQL reports healthy, but the first
# connection can still lose a race with the server finishing its startup.
attempt=0
until php artisan migrate --force >/dev/null 2>&1; do
    attempt=$((attempt + 1))

    if [ "$attempt" -ge 30 ]; then
        echo "Database still unreachable after $attempt attempts. Last error:" >&2
        php artisan migrate --force
        exit 1
    fi

    echo "Waiting for the database... ($attempt)"
    sleep 2
done

echo "Migrations are up to date."

# There is no registration endpoint, so the API is unusable without an account.
# The seeder uses firstOrCreate, so this is safe on every start.
php artisan db:seed --class=ApiUserSeeder --force

# Demo customers and services. Off by default because it appends: switch it on
# for a first run, or use `docker compose exec app php artisan db:seed`.
if [ "${SEED_DEMO_DATA}" = "true" ]; then
    php artisan db:seed --force
fi

php artisan config:clear
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
