FROM php:8.2-apache

# Instalar certificados raíz CA (necesarios para TLS con TiDB Cloud) y extensiones PHP
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    libonig-dev \
    && update-ca-certificates \
    && docker-php-ext-install mysqli mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Copiar el código de la tienda al directorio raíz de Apache
COPY . /var/www/html/

# Ajustar permisos de lectura para Apache
RUN chown -R www-data:www-data /var/www/html

# Configurar Apache para escuchar en el puerto dinámico de Render ($PORT) o 80 en local
CMD ["sh", "-c", "sed -i \"s/80/\${PORT:-80}/g\" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"]
