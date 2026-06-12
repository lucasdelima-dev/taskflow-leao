FROM php:8.3-fpm-alpine

ARG APP_ENV=production

RUN apk add --no-cache bash git unzip libzip-dev postgresql-dev $PHPIZE_DEPS \
    && docker-php-ext-install pdo pdo_pgsql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/api

COPY apps/api/composer.json apps/api/composer.lock ./
RUN if [ "$APP_ENV" = "local" ] || [ "$APP_ENV" = "development" ]; then \
        composer install --no-interaction --prefer-dist --optimize-autoloader; \
    else \
        composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader; \
    fi

COPY apps/api ./

RUN chown -R www-data:www-data /var/www/api

CMD ["php-fpm"]
