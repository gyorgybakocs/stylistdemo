ARG IMG_PREFIX
FROM ${IMG_PREFIX}/php-${IMG_PREFIX}:latest AS base
ARG IMG_PREFIX
ARG COMPOSER_IMAGE

RUN apt-get update && apt-get install -y \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libpq-dev \
    zip \
    unzip \
    git \
    curl \
    supervisor \
    procps

RUN rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo_pgsql pgsql mbstring exif pcntl bcmath gd zip

FROM ${IMG_PREFIX}/composer-${IMG_PREFIX}:latest AS composer_stage
FROM base
COPY --from=composer_stage /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

RUN rm -rf /var/www/html/*

COPY .env /var/www/.env
COPY docker/laravel/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/laravel/supervisor/websocket-worker.conf /etc/supervisor/conf.d/websocket-worker.conf
#COPY docker/laravel/php/php.ini /usr/local/etc/php/conf.d/custom.ini
COPY docker/laravel/src/ /src/
COPY docker/laravel/migrations/ /migrations/

RUN sed -i 's/listen = 127.0.0.1:9000/listen = 9000/' /usr/local/etc/php-fpm.d/www.conf

COPY docker/laravel/scripts/ /usr/local/bin/
RUN chmod +x /usr/local/bin/*.sh

HEALTHCHECK --interval=30s --timeout=5s --start-period=30s --retries=3 \
    CMD php -v || exit 1

EXPOSE 9000

CMD ["php-fpm"]