FROM php:8.3-cli

# Install library sistem & ekstensi PHP yang dibutuhkan Laravel 12, Filament 4, Excel, PDF, & Supabase
RUN apt-get update && apt-get install -y \
    git unzip curl libpq-dev libicu-dev libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_pgsql pgsql intl zip gd bcmath xml \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install dependency PHP (production)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Siapkan izin folder storage & cache Laravel
RUN mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Jalankan Laravel memakai port yang diberikan Render
CMD sh -c "php artisan config:clear && php artisan storage:link || true && php artisan serve --host=0.0.0.0 --port=\${PORT:-8000}"