FROM composer:2 AS dependencias
WORKDIR /app
COPY composer.json ./
COPY app ./app
COPY core ./core
RUN composer install --no-dev --no-interaction --optimize-autoloader

FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY docker/php.ini "$PHP_INI_DIR/conf.d/empregamur.ini"
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
# O Render informa a porta pela variável PORT
RUN sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf
ENV PORT=10000

WORKDIR /var/www/empregamur
COPY app ./app
COPY core ./core
COPY public ./public
COPY --from=dependencias /app/vendor ./vendor

EXPOSE 10000
