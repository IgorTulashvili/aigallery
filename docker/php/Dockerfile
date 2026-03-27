FROM php:8.1-fpm

# Системные зависимости
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        intl \
        zip \
        gd \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# PHP upload limits
COPY uploads.ini /usr/local/etc/php/conf.d/uploads.ini

# Удобства
RUN useradd -ms /bin/bash devuser
USER devuser

WORKDIR /var/www/html
