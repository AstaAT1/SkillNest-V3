FROM php:8.3-apache

# Install the MySQL driver for PDO.
RUN docker-php-ext-install pdo_mysql