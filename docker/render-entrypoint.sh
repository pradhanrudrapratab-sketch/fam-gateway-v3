#!/bin/sh
set -eu

: "${PORT:=10000}"

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
  php artisan migrate --force --no-interaction
fi

# Render worker/cron services provide their command as Docker CMD. They do not
# need Apache; execute the requested process directly after optional migration.
if [ "$#" -gt 0 ]; then
  exec "$@"
fi

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Apache must listen on Render's assigned port.
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
