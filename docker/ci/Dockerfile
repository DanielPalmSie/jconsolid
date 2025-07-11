FROM php:8.3-alpine AS base

RUN apk add --update-cache \
    openssh-client \
    git \
    libzip-dev \
    libxml2-dev \
    icu-dev

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

RUN php -v && composer --version

FROM base AS dev

RUN apk add rsync

RUN apk add --update-cache \
    --update linux-headers \
    --virtual build-dependencies \
    $PHPIZE_DEPS

RUN pecl install \
    xdebug-3.4.1

RUN docker-php-ext-configure intl

RUN docker-php-ext-install \
    intl \
    zip \
    mysqli \
    pdo_mysql \
    soap \
    sockets

RUN docker-php-ext-enable \
    xdebug \
    intl

RUN echo "xdebug.mode=coverage" >> $PHP_INI_DIR/conf.d/docker-php-ext-xdebug.ini

RUN apk del build-dependencies

RUN mkdir -p ~/.ssh && chmod 700 ~/.ssh

FROM dev AS localhost

RUN git config --global --add safe.directory /var/www/jackpot-consolidator

VOLUME /var/www/jackpot-consolidator
WORKDIR /var/www/jackpot-consolidator