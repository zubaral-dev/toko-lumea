#!/usr/bin/env bash
set -e

# Configure Apache to listen on $PORT (default 7860)
PORT="${PORT:-7860}"
sed -ri -e "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri -e "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Default production environment if not provided externally
export APP_NAME="${APP_NAME:-LUMEA Accessories}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"
export CACHE_STORE="${CACHE_STORE:-file}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-sync}"

if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:gRKLq9+J0HmWOULpp9HCOzupvXqtcTaaSiElk0z6FtY="
fi

# Default to SQLite if no external DB is configured
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
if [ "${DB_CONNECTION}" = "sqlite" ]; then
    export DB_DATABASE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "${DB_DATABASE}" ]; then
        touch "${DB_DATABASE}"
        chmod 666 "${DB_DATABASE}" || true
    fi
fi

# Write runtime .env if missing so mod_php and artisan always share the exact same config
if [ ! -f /var/www/html/.env ]; then
    cat > /var/www/html/.env <<EOF
APP_NAME="${APP_NAME}"
APP_ENV=${APP_ENV}
APP_KEY=${APP_KEY}
APP_DEBUG=${APP_DEBUG}
DB_CONNECTION=${DB_CONNECTION}
DB_DATABASE=${DB_DATABASE:-}
SESSION_DRIVER=${SESSION_DRIVER}
CACHE_STORE=${CACHE_STORE}
QUEUE_CONNECTION=${QUEUE_CONNECTION}
EOF
fi

# Symlink public/storage -> storage/app/public so newly uploaded files are served immediately
# (a one-time copy at boot left uploads made after startup returning 404)
mkdir -p /var/www/html/storage/app/public
cp -an /opt/seed-public/. /var/www/html/storage/app/public/ 2>/dev/null || true
chmod -R 777 /var/www/html/storage/app/public 2>/dev/null || true
rm -rf /var/www/html/public/storage
php artisan storage:link --force

# Run migrations
# Wait for the database (Postgres may still be starting) before migrating
for i in $(seq 1 30); do
    if php artisan migrate --force; then break; fi
    echo "Database not ready, retrying ($i/30)..."
    sleep 3
done

# Seed catalog if products table is empty
PRODUCT_COUNT=$(php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
try { echo App\Models\Product::count(); } catch (Throwable $e) { echo 0; }
')

if [ "${PRODUCT_COUNT}" = "0" ]; then
    php artisan db:seed --class=ProductCatalogSeeder --force || true
fi

# Always ensure default admin exists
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

php artisan config:clear
php artisan route:clear
php artisan view:clear

# Make sure exactly one Apache MPM (prefork, required by mod_php) is enabled.
# Crashes with "AH00534: More than one MPM loaded" otherwise.
a2dismod -f mpm_event mpm_worker >/dev/null 2>&1 || true
a2enmod mpm_prefork >/dev/null 2>&1 || true
if ! apache2ctl -t >/dev/null 2>&1; then
    echo "Apache config test failed; MPM modules enabled:"
    ls -l /etc/apache2/mods-enabled | grep -i mpm || true
    grep -rniE "LoadModule +mpm_" /etc/apache2 2>/dev/null | head -20 || true
    apache2ctl -t || true
fi

exec apache2-foreground
