# syntax=docker/dockerfile:1
FROM php:8.2.12-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY ./www /var/www/html