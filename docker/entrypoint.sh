#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Bind Apache to Render's dynamic PORT
printf "Listen %s\n" "$PORT" > /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure runtime directories and storage symlink exist
mkdir -p \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/storage/app/public \
    /var/www/html/storage/app/private \
    /var/www/html/bootstrap/cache

rm -rf /var/www/html/public/storage
ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

cd /var/www/html

# Clear stale caches before running migrations
php artisan config:clear || true

# Run database migrations automatically when DB_HOST is configured
if [ -n "$DB_HOST" ]; then
    echo "[entrypoint] Running database migrations..."
    php artisan migrate --force

    if [ "${SEED_IF_EMPTY:-false}" = "true" ]; then
        USER_COUNT=$(php -r '
            require "vendor/autoload.php";
            $app = require "bootstrap/app.php";
            $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
            echo \App\Models\User::count();
        ' 2>/dev/null || echo "1")

        if [ "$USER_COUNT" = "0" ]; then
            echo "[entrypoint] Empty database detected — running DatabaseSeeder..."
            php artisan db:seed --force
        else
            echo "[entrypoint] Database already seeded (users: $USER_COUNT) — skipping seeder."
        fi
    fi
fi

# Cache configuration, routes, and Blade views for production speed
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[entrypoint] Starting Apache on port ${PORT}..."
exec apache2-foreground
