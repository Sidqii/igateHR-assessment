# ==============================================================================
# Stage 1: Build Frontend Assets (Vite, TailwindCSS, JS/CSS)
# ==============================================================================
FROM node:20-alpine AS frontend
WORKDIR /app

# Copy dependency definitions
COPY package*.json ./
RUN npm ci

# Copy source files needed for Vite build
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

# Build production assets
RUN npm run build

# ==============================================================================
# Stage 2: Install Composer Dependencies
# ==============================================================================
FROM composer:2 AS composer_base
WORKDIR /app

# Copy composer definitions
COPY composer.json composer.lock ./

# Install production dependencies without dev tools
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-plugins \
    --no-scripts \
    --prefer-dist \
    --ignore-platform-reqs \
    --optimize-autoloader

# ==============================================================================
# Stage 3: Final Production Image (PHP 8.3-FPM + Nginx + Supervisor on Alpine)
# ==============================================================================
FROM php:8.3-fpm-alpine

# Set working directory
WORKDIR /var/www/html

# Install required system packages, libraries, Nginx, and Supervisor
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    bash \
    libpng \
    libpng-dev \
    libjpeg-turbo \
    libjpeg-turbo-dev \
    freetype \
    freetype-dev \
    libzip \
    libzip-dev \
    icu-data-full \
    icu-libs \
    icu-dev \
    libxml2 \
    libxml2-dev \
    oniguruma \
    oniguruma-dev \
    $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        zip \
        opcache \
    && apk del --no-network \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        icu-dev \
        libxml2-dev \
        oniguruma-dev \
        $PHPIZE_DEPS

# Install Composer CLI into the final image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy configuration files
COPY docker/nginx/default.conf /etc/nginx/http.d/default.conf
COPY docker/php/local.ini /usr/local/etc/php/conf.d/local.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

# Ensure proper line endings and execution rights on entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh

# Create required runtime directories for Nginx and Supervisor
RUN mkdir -p /var/log/supervisor /var/run/supervisor /run/nginx

# Copy application source code
COPY . /var/www/html

# Copy pre-installed vendor and compiled Vite assets
COPY --from=composer_base /app/vendor /var/www/html/vendor
COPY --from=frontend /app/public/build /var/www/html/public/build

# Complete composer classmap optimization
RUN composer dump-autoload --optimize --no-dev --ignore-platform-reqs

# Set permissions for web server
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Expose HTTP port
EXPOSE 80

# Define entrypoint and default container command
ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
