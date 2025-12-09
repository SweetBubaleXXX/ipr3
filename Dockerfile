FROM php:8.3-cli

# Установка необходимых пакетов
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Установка Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Копирование файлов проекта
COPY . .

# Установка зависимостей
RUN composer install --no-interaction --prefer-dist

CMD ["./vendor/bin/phpunit"]

