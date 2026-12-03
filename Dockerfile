# Imagen base oficial de PHP 8.2 que ya incluye el servidor Apache
FROM php:8.2-apache

# Extensiones PHP necesarias para conectar con MariaDB/MySQL mediante PDO
# (sin esto, PHP no puede hablar con la base de datos)
RUN docker-php-ext-install pdo pdo_mysql

# Copiamos el código fuente (carpeta src/) a la ruta pública de Apache
# Si cambias el código, hay que reconstruir la imagen con --build
COPY src/ /var/www/html/

# Permisos para el usuario de Apache (www-data) sobre los ficheros copiados
RUN chown -R www-data:www-data /var/www/html

# Documenta que el contenedor escucha en el puerto 80
# (el mapeo al 8080 de tu equipo se hace en el docker-compose.yml)
EXPOSE 80