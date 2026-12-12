FROM php:8.2-cli

# Install library sistem dan ekstensi PostgreSQL + Intl untuk CodeIgniter 4
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    unzip \
    git \
    && docker-php-ext-install pgsql pdo_pgsql intl

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set folder kerja
WORKDIR /app
COPY . /app

# Install dependensi PHP
RUN composer install --no-dev --optimize-autoloader

# Beri izin tulis pada folder writable CodeIgniter
RUN chmod -R 777 writable

# Jalankan server CodeIgniter pada port yang diminta Render
CMD php spark serve --host 0.0.0.0 --port ${PORT:-8080}