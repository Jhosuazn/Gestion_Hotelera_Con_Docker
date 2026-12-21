FROM php:8.2-apache-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        ca-certificates curl unzip libcurl4-openssl-dev libonig-dev \
        libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql curl gd mbstring \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html

# Se conserva vendor de esta copia y se reconcilia con el lock, sin actualizarlo.
COPY extensiones/ ./extensiones/
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --working-dir=extensiones \
        --no-dev --prefer-dist --no-interaction --no-progress --no-scripts --no-plugins \
    && composer check-platform-reqs --working-dir=extensiones --no-dev

COPY .htaccess config.php index.php ./
COPY app/ ./app/
COPY backend/ ./backend/
COPY database/ ./database/
COPY scripts/ ./scripts/
COPY tests/ ./tests/
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/hotel.ini
COPY docker/entrypoint.sh /usr/local/bin/hotel-entrypoint
COPY docker/verificar.php /opt/hotel/verificar.php

RUN sed -i 's/\r$//' /usr/local/bin/hotel-entrypoint \
    && chmod 755 /usr/local/bin/hotel-entrypoint \
    && chown -R www-data:www-data app/Vistas/Admin/img \
    && find app backend scripts tests -name '*.php' -print0 | xargs -0 -n1 php -l \
    && php -l config.php && php -l index.php && php -l /opt/hotel/verificar.php

ENTRYPOINT ["hotel-entrypoint"]
CMD ["apache2-foreground"]
