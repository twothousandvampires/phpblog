FROM php:8.1-fpm-alpine

RUN apk add --no-cache mariadb-client \
    && docker-php-ext-install pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY src/ .

CMD ["sh", "-c", "sleep 15 && composer install && mkdir -p templates_c cache && chmod 777 templates_c cache && php seed.php && php-fpm"]