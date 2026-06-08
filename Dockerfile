# Multi-stage build for Laravel application
FROM php:8.4-fpm-alpine AS base

# Install system dependencies
RUN apk add --no-cache \
    curl \
    git \
    zip \
    unzip \
    sqlite \
    autoconf \
    gcc \
    g++ \
    make \
    && docker-php-ext-install pdo pdo_mysql \
    && pecl install redis \
    && docker-php-ext-enable redis

# Install Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/local/bin/composer

# Set working directory
WORKDIR /app

# Copy application files
COPY apps/api /app

# Install PHP dependencies
RUN composer install --no-interaction --no-dev --optimize-autoloader

# Create necessary directories and set permissions
RUN mkdir -p storage/logs storage/framework/cache storage/framework/sessions storage/framework/views \
    && chmod -R 775 storage bootstrap/cache

# Development stage with additional tools
FROM base AS development

# Install development dependencies
RUN apk add --no-cache \
    linux-headers \
    npm \
    bash

# Install development composer packages
RUN composer install --no-interaction

# Install npm dependencies
RUN npm install

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

# Production stage (lightweight)
FROM base AS production

EXPOSE 9000

CMD ["php-fpm"]
