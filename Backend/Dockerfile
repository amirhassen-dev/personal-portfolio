FROM php:8.4-fpm-alpine

# Install system dependencies, nginx, supervisor, CA certs (for TiDB SSL), and PHP extensions
RUN apk add --no-cache \
    bash \
    ca-certificates \
    curl \
    gettext \
    git \
    icu-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    libzip-dev \
    nginx \
    oniguruma-dev \
    supervisor \
    unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        bcmath \
        gd \
        intl \
        mbstring \
        opcache \
        pdo_mysql \
        zip \
    && update-ca-certificates

# Install Composer from official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for better Docker layer caching
COPY composer.json composer.lock ./

ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Copy application source
COPY . .

# Run package discovery now that full source is present
RUN composer dump-autoload --optimize --no-dev

# Configure Nginx & Supervisor
COPY conf/nginx/nginx-site.conf /etc/nginx/templates/default.conf.template
COPY conf/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY scripts/00-laravel-deploy.sh /usr/local/bin/00-laravel-deploy.sh

RUN sed -i 's/\r$//' /usr/local/bin/00-laravel-deploy.sh \
    && chmod +x /usr/local/bin/00-laravel-deploy.sh \
    && mkdir -p /var/www/html/storage/logs \
        /var/www/html/storage/framework/cache/data \
        /var/www/html/storage/framework/sessions \
        /var/www/html/storage/framework/views \
        /var/www/html/bootstrap/cache \
        /run/nginx \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Production PHP/Laravel defaults (override sensitive values in Render Environment tab)
ENV APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    PORT=80

EXPOSE 80

CMD ["/usr/local/bin/00-laravel-deploy.sh"]
