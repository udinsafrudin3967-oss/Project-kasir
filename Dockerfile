# ===== Stage 1: Build aset Vite pakai Node =====
FROM node:20 AS build-frontend
WORKDIR /app
COPY package.json package-lock.json* ./
RUN npm install
COPY . .
RUN npm run build

# ===== Stage 2: Aplikasi PHP =====
FROM php:8.2-cli

RUN apt-get update && apt-get install -y git unzip libpng-dev libonig-dev libzip-dev libsqlite3-dev \
 && docker-php-ext-install gd bcmath zip pdo_sqlite pdo_mysql

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .
COPY --from=build-frontend /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && touch database/database.sqlite \
 && chmod -R 777 storage bootstrap/cache

EXPOSE 8080

CMD ["sh", "-c", "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"]
