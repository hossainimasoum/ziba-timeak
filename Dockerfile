FROM php:8.3-cli-alpine

RUN apk add --no-cache \
    bash \
    curl \
    git \
    icu-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    oniguruma-dev \
    sqlite \
    sqlite-dev \
    unzip \
  && docker-php-ext-configure gd --with-freetype --with-jpeg \
  && docker-php-ext-install -j$(nproc) \
    bcmath \
    gd \
    intl \
    mbstring \
    pdo \
    pdo_mysql \
    pdo_sqlite \
    zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . /app

RUN composer install --no-dev --optimize-autoloader --no-interaction \
  && chmod +x /app/docker/entrypoint.sh \
  && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache database \
  && chmod -R 775 storage bootstrap/cache database

ENV PORT=8000
EXPOSE 8000

ENTRYPOINT ["/app/docker/entrypoint.sh"]
