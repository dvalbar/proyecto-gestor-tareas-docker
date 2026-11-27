FROM php:8.2-apache

# Extensiones PHP necesarias para conectar con MariaDB/MySQL mediante PDO
RUN docker-php-ext-install pdo pdo_mysql

# Copiamos el código fuente a la ruta pública de Apache
COPY src/ /var/www/html/

# Permisos para el usuario de Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
