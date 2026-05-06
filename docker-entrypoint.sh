#!/bin/bash

set -e

# Install dependencies
composer install --no-interaction --prefer-dist --optimize-autoloader

# Generate app key if not set
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

# Run migrations
php artisan migrate --force

# If a command is provided (e.g. "php artisan test"), run it.
# Otherwise, start PHP-FPM for normal web serving.
if [ "$#" -gt 0 ]; then
    exec "$@"
else
    exec php-fpm
fi
