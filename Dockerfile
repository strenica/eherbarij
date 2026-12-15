# 1. korak: zgradi statične vire (CSS, pisave)
FROM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

# 2. korak: aplikacija (PHP-FPM)
FROM php:8.5-fpm-alpine AS app
WORKDIR /app

RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS postgresql-dev oniguruma-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql mbstring \
    && apk del .build-deps \
    && apk add --no-cache libpq oniguruma

ENV COMPOSER_ALLOW_SUPERUSER=1

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

ENTRYPOINT ["entrypoint"]
CMD ["php-fpm"]

# 3. korak: spletni strežnik s statičnimi datotekami
FROM nginx:1.27-alpine AS web
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=app /app/public /app/public
