FROM php:8.3-apache

# Install system dependencies and PHP extensions required by Laravel & PhpSpreadsheet
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libonig-dev \
    libicu-dev \
    libpq-dev \
    libsqlite3-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        pdo_pgsql \
        pdo_sqlite \
        mbstring \
        xml \
        zip \
        gd \
        bcmath \
        intl \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite for Laravel pretty URLs
RUN a2enmod rewrite

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Keep the repo's ../htdocs + ../laravel_app layout under /var/www
WORKDIR /var/www
COPY . /var/www

# Configure Apache to serve /var/www/htdocs on Render's dynamic $PORT (default 8080)
RUN sed -i 's!/var/www/html!/var/www/htdocs!g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/htdocs>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/htdocs-override.conf \
    && a2enconf htdocs-override

# Install production PHP dependencies
WORKDIR /var/www/laravel_app
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p storage/framework/cache/data \
                storage/framework/sessions \
                storage/framework/views \
                storage/logs \
                storage/app/private/statements \
                storage/app/private/invoices \
                storage/app/private/exports \
                bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

# Bind Apache to Render's $PORT, prepare SQLite if used, and run migrations at startup
CMD sh -c "PORT=\${PORT:-8080}; \
    sed -i \"s/Listen 80/Listen \${PORT}/g\" /etc/apache2/ports.conf; \
    sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:\${PORT}>/g\" /etc/apache2/sites-available/000-default.conf; \
    if [ -z \"\${DB_CONNECTION}\" ]; then export DB_CONNECTION=sqlite; fi; \
    if [ \"\${DB_CONNECTION}\" = \"sqlite\" ]; then \
        touch /var/www/laravel_app/database/database.sqlite; \
        chown www-data:www-data /var/www/laravel_app/database /var/www/laravel_app/database/database.sqlite; \
        chmod 775 /var/www/laravel_app/database; \
        chmod 664 /var/www/laravel_app/database/database.sqlite; \
    fi; \
    php /var/www/laravel_app/artisan migrate --force || echo 'Migration skipped or failed'; \
    exec apache2-foreground"
