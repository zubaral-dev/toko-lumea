#!/usr/bin/env bash
set -e

# Configure Apache to listen on Render's $PORT (default 80)
PORT="${PORT:-80}"
sed -ri -e "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri -e "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure .env exists for artisan commands
if [ ! -f /var/www/html/.env ]; then
    touch /var/www/html/.env
fi

# Default to SQLite if no external DB is configured (allows zero-cost boot on Render)
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
if [ "${DB_CONNECTION}" = "sqlite" ]; then
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "${DB_DATABASE}" ]; then
        touch "${DB_DATABASE}"
        chown www-data:www-data "${DB_DATABASE}"
    fi
fi

# Link public storage
rm -rf /var/www/html/public/storage
php artisan storage:link || cp -r /var/www/html/storage/app/public /var/www/html/public/storage

# Run migrations
php artisan migrate --force

# Seed catalog + default admin/user if products table is empty
PRODUCT_COUNT=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try { echo App\Models\Product::count(); } catch (Throwable $e) { echo 0; }
')

if [ "${PRODUCT_COUNT}" = "0" ]; then
    php artisan db:seed --class=ProductCatalogSeeder --force || true
    php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    if (!App\Models\User::where("email", "admin@lumea.id")->exists()) {
        App\Models\User::create([
            "name" => "Admin LUMEA",
            "email" => "admin@lumea.id",
            "password" => bcrypt("admin123"),
            "role" => "admin",
        ]);
    }
    '
fi

# Clear & warm Laravel caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

exec apache2-foreground
