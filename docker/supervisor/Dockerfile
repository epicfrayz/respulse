FROM php:8.2-fpm-alpine

RUN apk update && apk upgrade && apk add --no-cache supervisor
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN docker-php-ext-enable pdo_mysql mysqli

RUN mkdir -p "/etc/supervisor/logs"

COPY ./docker/supervisor/config /etc/supervisor

CMD ["/usr/bin/supervisord", "-n", "-c",  "/etc/supervisor/supervisord.conf"]
