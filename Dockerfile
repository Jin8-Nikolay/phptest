FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    libssl-dev \
    pkg-config \
    unzip \
    default-mysql-client \
    libonig-dev \
    libmariadb-dev \
    libmariadb-dev-compat \
    curl \
    git \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-install pdo pdo_mysql \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
