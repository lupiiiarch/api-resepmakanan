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

# Siapkan file .env dari template env jika belum ada
RUN cp -n env .env || true

# Install dependensi PHP
RUN composer install --no-dev --optimize-autoloader

# Beri izin tulis pada folder writable CodeIgniter
RUN chmod -R 777 writable

# Buka port 8080 sesuai WEBSITES_PORT di Azure
EXPOSE 8080

# Jalankan PHP server langsung mengarah ke folder public di port 8080
CMD ["php", "-S", "0.0.0.0:8080", "-t", "public"]