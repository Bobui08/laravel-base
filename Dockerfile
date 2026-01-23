FROM php:8.2-fpm-alpine AS base

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    zip \
    unzip \
    oniguruma-dev \
    icu-dev \
    libxml2-dev \
    mariadb-client \
    supervisor

# Configure va install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache

# Install Redis extension
RUN apk add --no-cache --virtual .build-deps $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# ------------------------------------------------------------------------------
# STAGE 2: Development image
# ------------------------------------------------------------------------------
FROM base AS development

RUN apk add --no-cache nodejs npm

ARG UID=1000
ARG GID=1000

RUN addgroup -g ${GID} laravel \
    && adduser -u ${UID} -G laravel -s /bin/sh -D laravel

COPY docker/php/local.ini /usr/local/etc/php/conf.d/local.ini

RUN chown -R laravel:laravel /var/www/html

USER laravel

EXPOSE 9000

CMD ["php-fpm"]

# ------------------------------------------------------------------------------
# STAGE 3: Production build
# ------------------------------------------------------------------------------
FROM base AS production-build

RUN apk add --no-cache nodejs npm

COPY . .

RUN if [ -f .env.prod ]; then cp .env.prod .env; fi

RUN composer install --prefer-dist --no-interaction

RUN npm ci || npm install

RUN npm run build

RUN composer dump-autoload --optimize

RUN php artisan route:cache \
    && php artisan view:cache

RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# ------------------------------------------------------------------------------
# STAGE 4: Production image (final)
# ------------------------------------------------------------------------------
FROM base AS production

COPY --from=production-build /var/www/html /var/www/html

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

RUN echo "opcache.enable=1" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.memory_consumption=256" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.max_accelerated_files=20000" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.validate_timestamps=0" >> /usr/local/etc/php/conf.d/opcache.ini \
    && echo "opcache.interned_strings_buffer=16" >> /usr/local/etc/php/conf.d/opcache.ini

RUN addgroup -g 1000 laravel \
    && adduser -u 1000 -G laravel -s /bin/sh -D laravel

RUN chown -R laravel:laravel /var/www/html/storage \
    && chown -R laravel:laravel /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage \
    && chmod -R 775 /var/www/html/bootstrap/cache

USER laravel

EXPOSE 9000

CMD ["php-fpm"]
