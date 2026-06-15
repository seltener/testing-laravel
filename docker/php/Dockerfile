FROM dunglas/frankenphp:1.12.4-php8.5

RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    zip \
    procps \
    libicu-dev \
    libonig-dev \
    libzip-dev \
    libpq-dev \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    pkg-config \
 && install-php-extensions \
    pdo_pgsql \
    mbstring \
    exif \
    pcntl \
    bcmath \
    gd \
    intl \
    zip \
    redis \
    opcache \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2.10.1 /usr/bin/composer /usr/bin/composer

COPY docker/php/php.ini /usr/local/etc/php/conf.d/99-app.ini
COPY docker/php/Caddyfile /etc/caddy/Caddyfile

WORKDIR /app

