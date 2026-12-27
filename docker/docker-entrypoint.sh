#!/bin/sh
set -e

cd /var/www/html

port="${PORT:-80}"

sed -i "s/<VirtualHost \\*:[^>]*>/<VirtualHost \\*:${port}>/" /etc/apache2/sites-available/000-default.conf
sed -i "s/^Listen .*/Listen ${port}/" /etc/apache2/ports.conf

runuser -u www-data -- php artisan storage:link --force >/dev/null 2>&1 || true

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    runuser -u www-data -- php artisan migrate --force
fi

if [ "${RUN_SUPER_ADMIN_SEEDER:-false}" = "true" ]; then
    runuser -u www-data -- php artisan db:seed --class=Database\\Seeders\\SuperAdminSeeder --force
fi

exec "$@"
