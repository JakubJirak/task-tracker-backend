FROM php:8.4-fpm AS base

RUN apt-get update && apt-get install -y \
    curl \
    libpq-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    git \
    nginx \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql
RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

FROM base AS builder

WORKDIR /var/www

COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader

COPY . .

RUN mkdir -p bootstrap/cache
RUN mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

FROM base AS final

WORKDIR /var/www

COPY --from=builder /var/www/vendor ./vendor
COPY --from=builder /var/www/bootstrap ./bootstrap
COPY --from=builder /var/www/composer.json ./composer.json
COPY --from=builder /var/www/artisan ./artisan
COPY --from=builder /var/www/config ./config
COPY --from=builder /var/www/database ./database
COPY --from=builder /var/www/routes ./routes
COPY --from=builder /var/www/storage ./storage
COPY --from=builder /var/www/public ./public
COPY --from=builder /var/www/resources ./resources
COPY --from=builder /var/www/app ./app

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
COPY docker/nginx.conf /etc/nginx/conf.d/default.conf
RUN rm -f /etc/nginx/sites-enabled/default

RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www/bootstrap/cache \
    && chmod -R 755 /var/www/storage \
    && chmod +x /usr/local/bin/entrypoint

EXPOSE 80

CMD ["/usr/local/bin/entrypoint"]
