FROM php:8.4-fpm

# Установка системных зависимостей и расширений PHP
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    libpq-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && pecl install redis \
    && docker-php-ext-enable redis

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Настройка пользователя (чтобы файлы создавались от вашего имени)
ARG UID=1000
ARG GID=1000
RUN groupmod -g $GID www-data && usermod -u $UID -g $GID www-data

WORKDIR /var/www/html