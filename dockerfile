FROM php:8.3-apache

# Increase PHP memory limit for Drupal/Composer/Drush work.
RUN echo "memory_limit = 512M" > /usr/local/etc/php/conf.d/memory-limit.ini

# Install common Drupal PHP/system dependencies.
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    default-mysql-client \
    libfreetype-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions commonly needed by Drupal.
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mysqli opcache zip

# Enable Apache rewrite for Drupal clean URLs.
RUN a2enmod rewrite

# Point Apache to Drupal's /web docroot.
RUN sed -ri -e 's!/var/www/html!/var/www/html/web!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!/var/www/html/web!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html