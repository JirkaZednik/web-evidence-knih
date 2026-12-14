# syntax=docker/dockerfile:1

# 1) Kompilace SCSS do CSS
FROM node:22-alpine AS assets
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY assets ./assets
RUN npm run build

# 2) PHP závislosti (bez vývojových balíčků)
FROM composer:2 AS vendor
WORKDIR /build
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist

# 3) Výsledný obraz: PHP 8.3 + Apache
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

COPY docker/php.ini "$PHP_INI_DIR/conf.d/app.ini"
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/app
COPY . .
COPY --from=vendor /build/vendor ./vendor
COPY --from=assets /build/public/assets/css ./public/assets/css
