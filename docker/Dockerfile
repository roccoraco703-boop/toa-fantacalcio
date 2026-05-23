FROM php:8.2-apache

# 1. Installa pacchetti di sistema
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    libonig-dev \
    libxml2-dev \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 2. Abilita mod_rewrite
RUN a2enmod rewrite

# 3. Installa estensioni PHP (senza parallellismo per stabilita')
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd

RUN docker-php-ext-install pdo pdo_mysql mysqli
RUN docker-php-ext-install zip
RUN docker-php-ext-install opcache
RUN docker-php-ext-install mbstring
RUN docker-php-ext-install xml
RUN docker-php-ext-install intl

# 4. Redis extension (opzionale)
RUN pecl install redis && docker-php-ext-enable redis || true

WORKDIR /var/www/html

# 5. Permessi writable
RUN mkdir -p /var/www/html/writable/cache /var/www/html/writable/logs /var/www/html/writable/session /var/www/html/writable/uploads /var/www/html/writable/backups /var/www/html/writable/debugbar \
    && chmod -R 777 /var/www/html/writable

EXPOSE 80
CMD ["apache2-foreground"]
