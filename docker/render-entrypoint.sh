#!/bin/sh
set -eu
php artisan migrate --force
if [ "${SEED_DEMO_DATA:-false}" = "true" ]; then
    php artisan db:seed --class=DemoSeeder --force
fi
exec /usr/bin/supervisord -n -c /etc/supervisor/supervisord.conf
