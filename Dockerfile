FROM php:8.2-apache

# Habilitar módulos de Apache
RUN a2enmod rewrite

# Copiar archivos del juego
COPY . /var/www/html/

# Exponer puerto para Render
EXPOSE 80