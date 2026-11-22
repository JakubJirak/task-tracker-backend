#!/bin/sh

set -eu

cd /var/www

# Apply pending schema changes using the runtime database environment.
php artisan migrate --force

# Build Laravel's caches only after Dokploy has injected the container env.
php artisan optimize

php-fpm -D
exec nginx -g 'daemon off;'
