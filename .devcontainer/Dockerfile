FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && \
    apt-get install -y \
    git \
    unzip \
    curl \
    sudo \
    libonig-dev \
    libzip-dev \
    libxml2-dev \
    zip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libpq-dev \
    supervisor \
    cron \
    # Configure and install GD (Required for PDF generation)
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql mbstring zip exif pcntl bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-interaction

# Create a Dev User with sudo permissions (passwordless)
ARG DEV_USER=dev
RUN useradd -ms /bin/bash $DEV_USER \
&& usermod -aG www-data $DEV_USER \
&& echo "$DEV_USER ALL=(ALL) NOPASSWD:ALL" >> /etc/sudoers

# Set working directory
WORKDIR /var/www/html
    
# Install Redis extension
RUN pecl install redis && docker-php-ext-enable redis

# Install wait-for-it script
RUN curl -o /usr/local/bin/wait-for-it.sh https://raw.githubusercontent.com/vishnubob/wait-for-it/master/wait-for-it.sh  \
    && chmod +x /usr/local/bin/wait-for-it.sh \
    && ln -s /usr/local/bin/wait-for-it.sh /usr/local/bin/wait-for-it

# Copy application code
COPY . .

# Finalize Composer
RUN composer dump-autoload --optimize

# Ensure storage and vendor are writable
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache \
    && mkdir -p /run/php \
    && chown www-data:www-data /run/php

EXPOSE 9000

# Start cron + php-fpm
CMD ["sh", "-c", "service cron start && php-fpm"]