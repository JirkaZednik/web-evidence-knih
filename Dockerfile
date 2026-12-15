# syntax=docker/dockerfile:1

# 1) Compile SCSS to CSS
FROM node:22-alpine AS assets
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY assets ./assets
RUN npm run build

# 2) PHP dependencies (without dev packages) and an optimized class map of src/
FROM composer:2 AS vendor
WORKDIR /build
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --no-autoloader
COPY src ./src
RUN composer dump-autoload --no-dev --optimize

# 3) Final image: PHP 8.3 + Apache
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql opcache \
    && a2enmod rewrite headers

COPY docker/php.ini "$PHP_INI_DIR/conf.d/app.ini"
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/app
COPY . .
COPY --from=vendor /build/vendor ./vendor
COPY --from=assets /build/public/assets/css ./public/assets/css
