FROM php:8.4-apache

RUN apt-get update && apt-get install -y git unzip libzip-dev libpng-dev libonig-dev \
 && docker-php-ext-install pdo pdo_mysql mbstring zip gd bcmath \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

# Render terminates HTTPS in front of the app, so trust its proxy
RUN sed -i "s|^        //\$|        \$middleware->trustProxies(at: '*');|" bootstrap/app.php

RUN composer install --no-dev --optimize-autoloader --no-interaction

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R 775 storage bootstrap/cache

CMD ["sh", "-c", "sed -i \"s/80/${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf; php artisan storage:link || true; php artisan migrate --force || echo 'migration failed'; apache2-foreground"]
