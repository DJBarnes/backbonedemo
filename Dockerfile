# syntax=docker/dockerfile:1

# ---- base: PHP-FPM on Alpine (with SQLite) ------------------------------------
FROM php:8.4-fpm-alpine AS base

# fcgi provides cgi-fcgi, used by the health check.
RUN apk add --no-cache fcgi \
    && docker-php-ext-install opcache \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini "$PHP_INI_DIR/conf.d/zz-app.ini"
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-app.conf

WORKDIR /var/www/html

# ---- build: Composer dependencies (Slim) --------------------------------------
FROM base AS build
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# ---- app: the Slim API (the default target) ------------------------------------
FROM base AS app

ENV BACKBONEDEMO_DB=/data/backbonedemo.sqlite

# The code belongs to root, so the app can read it but not change it.
# The database lives in /data, a volume the app user owns.
COPY --from=build /var/www/html/vendor /var/www/html/vendor
COPY api /var/www/html/api
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod -R a+rX /var/www/html \
    && mkdir /data && chown www-data:www-data /data

USER www-data
ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]

# ---- web: nginx serving the page and passing /api/ to PHP ---------------------
FROM nginx:1.30-alpine AS web
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY index.html /var/www/html/
COPY css /var/www/html/css
COPY images /var/www/html/images
COPY js /var/www/html/js
COPY tpl /var/www/html/tpl
