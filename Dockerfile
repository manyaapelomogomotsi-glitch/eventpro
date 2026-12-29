FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && mkdir -p /var/www/html/uploads/profiles \
    && chown -R www-data:www-data /var/www/html/uploads

COPY . /var/www/html

EXPOSE 80
