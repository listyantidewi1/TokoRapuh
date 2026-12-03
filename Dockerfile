# Kotak aplikasi: PHP 8.3 + Apache, ditambah driver MySQL.
FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql
WORKDIR /var/www
