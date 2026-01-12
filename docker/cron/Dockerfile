FROM php:8.2-fpm-alpine

RUN apk update && apk upgrade
RUN docker-php-ext-install mysqli pdo pdo_mysql
RUN docker-php-ext-enable pdo_mysql mysqli

COPY ./docker/cron/config/crontab /etc/crontabs/root
# Give execution rights on the cron job
RUN chmod 0644 /etc/crontabs/root

# Apply cron job
RUN crontab /etc/crontabs/root

RUN touch /var/log/cron.log

CMD ["crond", "-f"]
# CMD cron && tail -f /var/log/cron.log