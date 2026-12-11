#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"
a2enmod rewrite proxy proxy_http proxy_wstunnel
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT}/g" /etc/apache2/sites-available/000-default.conf

cat <<'EOF' > /etc/apache2/conf-available/reverb-proxy.conf
ProxyPreserveHost On
ProxyPass /apps http://127.0.0.1:8080/apps
ProxyPassReverse /apps http://127.0.0.1:8080/apps
ProxyPass /app ws://127.0.0.1:8080/app
ProxyPassReverse /app ws://127.0.0.1:8080/app
EOF
a2enconf reverb-proxy

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:cache-components || true

php artisan storage:link --force || true
php artisan migrate --force

php artisan reverb:start --host=127.0.0.1 --port=8080 &
REVERB_PID=$!
sleep 1
if ! kill -0 "$REVERB_PID" 2>/dev/null; then
    echo "Laravel Reverb failed to start."
    wait "$REVERB_PID"
fi

exec apache2-foreground
