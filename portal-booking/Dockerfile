# Stage 1: Builder
FROM php:8.2-fpm-alpine AS builder

RUN apk add --no-cache $PHPIZE_DEPS zip unzip git curl libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring bcmath zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Salin semua source code Laravel (bukan cuma composer.json)
COPY . .

# Install dependensi (tanpa dev)
RUN composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --ignore-platform-reqs

# Stage 2: Final
FROM php:8.2-fpm-alpine

RUN apk add --no-cache zip unzip libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring bcmath zip

WORKDIR /var/www/html

COPY --from=builder /app /var/www/html

RUN chown -R www-data:www-data storage bootstrap/cache

CMD ["php-fpm"]
