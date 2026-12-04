
FROM php:8.3-apache

# Install PHP MySQL extensions
RUN docker-php-ext-install pdo pdo_mysql

# Copy application files
COPY app/ /var/www/html/

# Prepare database configuration directory
RUN mkdir -p /var/www/config

# Copy container database configuration
COPY config/db.container.php /var/www/config/db.local.php

# Set permissions
RUN chown -R www-data:www-data /var/www/html /var/www/config

EXPOSE 80
