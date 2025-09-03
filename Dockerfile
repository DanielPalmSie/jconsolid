# Production php-fpm app
ARG CI_REGISTRY=gitlab-registry.videoslots.com

FROM ${CI_REGISTRY}/utilities/base-php84-fpm:latest@sha256:e5e53415c8a80a8b986a27d035832003faab03c0f52f7866b694fd49defa8391

WORKDIR /var/www
COPY . /var/www
COPY .env.example .env

COPY /.docker/queue.conf /etc/supervisor/conf.d/queue.conf

RUN --mount=type=ssh composer install --classmap-authoritative --no-interaction --no-dev \
    && chown -R www-data:www-data .

RUN echo "* * * * * /usr/local/bin/php /var/www/artisan schedule:run >> /dev/stdout 2>&1" >> /var/spool/cron/crontabs/root
