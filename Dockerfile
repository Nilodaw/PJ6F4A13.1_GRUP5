FROM php:8.3-apache

# Paquetes + extensiones
RUN apt-get update && apt-get install -y \
    libzip-dev zip unzip \
    && docker-php-ext-install mysqli \
    && a2enmod rewrite ssl headers

# Composer (para DomPDF)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Certs y vhosts
RUN mkdir -p /etc/apache2/certs
COPY apache/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY apache/default-ssl.conf /etc/apache2/sites-available/default-ssl.conf

RUN a2ensite default-ssl

WORKDIR /var/www/html
