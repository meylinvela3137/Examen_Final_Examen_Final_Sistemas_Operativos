FROM php:8.2-apache

# Instalar dependencias necesarias para Composer y MySQL
RUN apt-get update && apt-get install -y zip unzip git && \
    docker-php-ext-install pdo pdo_mysql

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copiar configuración de Apache
COPY 000-default.conf /etc/apache2/sites-available/000-default.conf

# Preparar directorio de trabajo
WORKDIR /var/www/html

# Copiar composer.json e instalar dependencias
COPY composer.json ./
RUN composer install --no-dev --optimize-autoloader

# Copiar el resto del código
COPY . .

# Habilitar rewrite de Apache
RUN a2enmod rewrite
