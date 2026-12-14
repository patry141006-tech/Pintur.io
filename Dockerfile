FROM php:8.3-apache

# Habilita URLs amigables (.htaccess)
RUN a2enmod rewrite

# Render asigna el puerto por la variable PORT; Apache escucha en él
ENV PORT=10000
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf

# Extensiones PHP opcionales (descomenta las que necesites)
# RUN docker-php-ext-install pdo pdo_mysql
# RUN apt-get update && apt-get install -y libpq-dev && docker-php-ext-install pdo pdo_pgsql

# Copia el código de la app
COPY . /var/www/html/

# Permisos para que PHP pueda leer y escribir
RUN chown -R www-data:www-data /var/www/html

EXPOSE 10000