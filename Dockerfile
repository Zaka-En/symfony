FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql intl mbstring xml opcache \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock symfony.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --ignore-platform-req=ext-xml

COPY . .

RUN composer dump-autoload --optimize --no-dev

EXPOSE 8080

CMD ["sh", "-c", "php bin/console assets:install public --symlink && php -S 0.0.0.0:8080 -t public"]
