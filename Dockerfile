FROM php:8.4-apache
RUN apt-get update && apt-get install -y \
    libonig-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_mysql mbstring
WORKDIR /var/www/html
RUN a2enmod rewrite
COPY apache.conf /etc/apache2/sites-available/000-default.conf
COPY . /var/www/html
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
RUN composer install
EXPOSE 80