FROM php:8.4-fpm-alpine

WORKDIR /app

# Install system dependencies
RUN apk add --no-cache \
    git \
    curl \
    zip \
    unzip \
    mysql-client \
    supervisor \
    libzip-dev \
    && rm -rf /var/cache/apk/*

# Install PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    bcmath \
    pcntl \
    zip \
    && docker-php-ext-enable \
    pdo \
    pdo_mysql \
    bcmath \
    pcntl \
    zip

# Install Redis PHP extension
RUN apk add --no-cache --virtual .redis-build-deps \
    autoconf \
    g++ \
    make \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .redis-build-deps

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copy composer files
COPY composer.json composer.lock ./

# Install PHP dependencies
RUN composer install --no-dev --no-scripts --no-interaction

# Copy application
COPY . .

# Generate autoload (skip scripts to avoid Pulse errors)
RUN composer dump-autoload --no-scripts --no-interaction

# Create storage directories with proper permissions
RUN mkdir -p storage/logs storage/app storage/framework/{sessions,views,cache} bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap

# Set proper permissions
RUN chmod -R 775 storage bootstrap/cache

# Copy PHP configuration
COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-custom.ini

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
