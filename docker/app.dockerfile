FROM php:8.4-fpm

RUN apt-get update && apt-get install -y  \
    --no-install-recommends \
    zlib1g-dev libpng-dev libicu-dev \
    && docker-php-ext-install pdo_mysql gd intl

WORKDIR /var/www/

COPY docker/docker-entrypoint.sh /usr/local/bin/

RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]

CMD ["php-fpm"]
