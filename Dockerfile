FROM gitlab-registry.videoslots.com/utilities/base-php84-fpm:latest

WORKDIR /var/www

COPY --chown=www-data:www-data . /var/www

# Setup PHP & Laravel
RUN apk --no-cache add build-base gcc make autoconf mysql-client linux-headers \
    && sed -i 's/opcache.jit=tracing/opcache.jit=disable/' '/usr/local/etc/php/conf.d/php.ini' \
    && sed -i 's/opcache.enable=1/opcache.enable=0/' '/usr/local/etc/php/conf.d/php.ini' \
    && sed -i 's/opcache.enable_cli=1/opcache.enable_cli=0/' '/usr/local/etc/php/conf.d/php.ini' \
    && pecl install pcov xdebug \
    && docker-php-ext-enable pcov xdebug \
    && composer install -n \
    && cp -p .env.example .env
