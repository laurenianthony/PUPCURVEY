#!/usr/bin/env bash
set -e

# Configure Apache to listen on Render's assigned PORT (defaults to 80)
PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Clear and rebuild Laravel caches with runtime environment variables
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components || true

# Create public storage symlink if missing
php artisan storage:link --force || true

# Run pending database migrations safely
php artisan migrate --force

# Start Apache in the foreground
exec apache2-foreground