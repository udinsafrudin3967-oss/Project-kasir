FROM php:8.2-cli

# Install ekstensi PHP & tool
RUN apt-get update && apt-get install -y git unzip libpng-dev libonig-dev libzip-dev libsqlite3-dev curl \
 && docker-php-ext-install gd bcmath zip pdo_sqlite pdo_mysql

# Install Node.js 20 (WAJIB untuk Vite)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
 && apt-get install -y nodejs

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install PHP dependency, Install NPM, BUILD VITE, set permission
RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && npm install \
 && npm run build \
 && touch database/database.sqlite \
 && chmod -R 777 storage bootstrap/cache

EXPOSE 8080

# CMD format JSON (menghilangkan warning)
CMD ["sh", "-c", "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8080}"]
