FROM php:8.3-fpm-alpine

RUN apk add --no-cache icu-libs oniguruma unzip \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql mbstring bcmath opcache intl \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

ARG APP_UID=1000
ARG APP_GID=1000

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --optimize-autoloader

COPY . .
RUN composer dump-autoload --no-dev --optimize \
    && chown -R "$APP_UID:$APP_GID" storage bootstrap/cache

CMD ["php-fpm"]
