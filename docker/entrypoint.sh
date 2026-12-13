#!/bin/sh
set -e

if [ "$1" = "php-fpm" ]; then
    # Create the database with the starting data on first start.
    php -r 'require "/var/www/html/api/database.php"; getConnection();'
fi

exec "$@"
