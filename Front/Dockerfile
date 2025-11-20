# Usar imagen base de PHP con Apache
FROM php:8.2-apache

# Configurar Apache Document Root
ENV APACHE_DOCUMENT_ROOT /var/www/html
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && a2enmod rewrite

# Establecer directorio de trabajo
WORKDIR /var/www/html

# Copiar el archivo PHP directamente
COPY public/index.php ./index.php

# Establecer permisos
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Exponer puerto
EXPOSE 80

# Comando de inicio
CMD ["apache2-foreground"]