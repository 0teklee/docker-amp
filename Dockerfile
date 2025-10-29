FROM php:8.2-apache

# 필요한 패키지 설치 (GD, mbstring, PDO 등)
RUN apt-get update && apt-get install -y \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libonig-dev \ 
    zip unzip git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd mysqli pdo pdo_mysql mbstring \
    && rm -rf /var/lib/apt/lists/*

# Apache mod_rewrite 활성화
RUN a2enmod rewrite

# 권한 설정
RUN chown -R www-data:www-data /var/www/html