FROM php:8.2-fpm-alpine

WORKDIR /var/www/laravel

RUN apk update && apk upgrade

# Устанавливаем системные зависимости для GD и ZIP
RUN apk add --no-cache \
    freetype-dev \
    libjpeg-turbo-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    git

# Устанавливаем PHP расширения
RUN docker-php-ext-configure gd --with-freetype --with-jpeg
RUN docker-php-ext-install \
    gd \
    zip \
    mysqli \
    pdo \
    pdo_mysql


RUN mv $PHP_INI_DIR/php.ini-development $PHP_INI_DIR/php.ini

RUN addgroup -g 1000 app && adduser -u 1000 -G app -s /bin/sh -D app

# Создаем папки storage и устанавливаем правильные права ДО копирования кода
RUN mkdir -p storage/logs storage/framework/{sessions,views,cache} bootstrap/cache
RUN chown -R app:app storage bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY docker/crontab /etc/crontabs/root

USER app