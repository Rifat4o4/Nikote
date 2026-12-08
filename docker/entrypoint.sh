#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Configure Apache to listen on Railway's dynamic PORT (default 8080)
PORT="${PORT:-8080}"
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite file exists if sqlite connection is active
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p /var/www/html/database
    touch /var/www/html/database/database.sqlite
    chown -R www-data:www-data /var/www/html/database
fi

# Ensure writable directories for Laravel runtime
mkdir -p storage/framework/{cache,sessions,views} storage/logs storage/app/public/parking-photos storage/app/private/nid bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Generate APP_KEY fallback only if none was provided via environment
if [ -z "${APP_KEY:-}" ]; then
    echo "WARNING: APP_KEY not set in environment; generating ephemeral key."
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Wait for MySQL if DB_CONNECTION=mysql
if [ "${DB_CONNECTION:-sqlite}" = "mysql" ]; then
    echo "Waiting for MySQL connection..."
    for i in $(seq 1 30); do
        if php -r '
            $url = getenv("DB_URL") ?: getenv("MYSQL_URL");
            if ($url) {
                $p = parse_url($url);
                $host = $p["host"] ?? "127.0.0.1";
                $port = $p["port"] ?? 3306;
            } else {
                $host = getenv("DB_HOST") ?: "127.0.0.1";
                $port = (int)(getenv("DB_PORT") ?: 3306);
            }
            $fp = @fsockopen($host, $port, $errno, $errstr, 2);
            if ($fp) { fclose($fp); exit(0); }
            exit(1);
        '; then
            echo "MySQL is ready!"
            break
        fi
        sleep 1
    done
fi

# Create public storage symlink
php artisan storage:link --force || true

# Run database migrations
php artisan migrate --force

# Seed initial Dhaka demo data only if users table is empty
USER_COUNT=$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    try {
        echo App\Models\User::count();
    } catch (Throwable $e) {
        echo "0";
    }
' 2>/dev/null || echo "0")

if [ "${USER_COUNT}" = "0" ]; then
    echo "Seeding initial Nikote Dhaka demo data..."
    php artisan db:seed --force
fi

# Clear and warm caches with live runtime environment variables
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan view:cache

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
