FROM php:8.4-apache

RUN a2enmod rewrite

RUN apt-get update && \
    apt-get install -y \
    libzip-dev \
    libicu-dev \
    unzip \
    mariadb-client && \
    docker-php-ext-install intl pdo_mysql mysqli zip && \
    rm -rf /var/lib/apt/lists/*

COPY ./docker/vhost.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

COPY . .

RUN find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \; \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

ENV COMPOSER_ALLOW_SUPERUSER=1

RUN composer install --no-interaction --optimize-autoloader \
    && composer clear-cache

EXPOSE 80

CMD ["apache2-foreground"]