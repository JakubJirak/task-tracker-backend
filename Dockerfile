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
RUN mkdir -p storage/framework/views

RUN ls -al storage


RUN php artisan optimize

FROM base AS final

WORKDIR /var/www

COPY --from=builder /var/www/vendor ./vendor
COPY --from=builder /var/www/bootstrap ./bootstrap
COPY --from=builder /var/www/composer.json ./composer.json
COPY --from=builder /var/www/storage ./storage
COPY --from=builder /var/www/public ./public
COPY --from=builder /var/www/app ./app

COPY --from=builder /var/www/.env ./.env

RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www/bootstrap/cache \
    && chmod -R 755 /var/www/storage

COPY docker/nginx.conf /etc/nginx/conf.d/default.conf

RUN echo "daemon off;" >> /etc/nginx/nginx.conf

EXPOSE 80

CMD ["sh", "-c", "php-fpm & nginx"]
