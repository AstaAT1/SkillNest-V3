FROM php:8.4-apache

# Install the MySQL driver for PDO.
RUN docker-php-ext-install pdo_mysql