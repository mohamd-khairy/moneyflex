# syntax=docker/dockerfile:1

# MoneyFlex API.
#
# Apache with mod_php in a single container: one process to run, and Laravel's
# public/.htaccess works as-is. Build and run it with docker-compose.yml, which
# adds the MySQL service.

FROM php:8.4-apache

# --- PHP extensions ----------------------------------------------------------
# pdo_mysql: the database. zip: lets Composer unpack archives itself.
# opcache: compiles PHP once instead of on every request.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libzip-dev \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql zip opcache \
    && rm -rf /var/lib/apt/lists/*

# --- Apache ------------------------------------------------------------------
# Laravel serves from public/, and its .htaccess needs AllowOverride to work.
RUN a2enmod rewrite \
    && sed -ri 's!DocumentRoot /var/www/html!DocumentRoot /var/www/html/public!' \
        /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n\tAllowOverride All\n\tRequire all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# --- Dependencies ------------------------------------------------------------
# Copied on their own first, so this layer is reused whenever only app code
# changes. Dev dependencies are included because Scribe serves /docs and
# swagger-api/swagger-ui provides the assets for /swagger; drop --dev with
# `--no-dev` if you do not want the documentation in the image.
COPY composer.json composer.lock ./
RUN composer install \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --no-scripts \
        --no-autoloader

# --- Application -------------------------------------------------------------
COPY . .

RUN composer dump-autoload --optimize --no-interaction \
    && php artisan swagger:publish \
    && mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache

# sed strips CRLF line endings, so the entrypoint still runs when the image is
# built from a Windows checkout.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint \
    && chmod +x /usr/local/bin/entrypoint

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=40s --retries=3 \
    CMD php -r "exit(@file_get_contents('http://127.0.0.1/') === false ? 1 : 0);"

ENTRYPOINT ["entrypoint"]
CMD ["apache2-foreground"]
