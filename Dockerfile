# Runtime PHP con Apache para CodeIgniter 4 (framework real).
FROM php:8.3-apache

# Extensiones que exige CodeIgniter 4
RUN apt-get update && apt-get install -y libicu-dev libonig-dev unzip \
 && docker-php-ext-install intl mbstring \
 && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction --ignore-platform-reqs

# DocumentRoot -> public/ (front controller de CI4)
RUN { \
      echo '<VirtualHost *:80>'; \
      echo '  DocumentRoot /var/www/html/public'; \
      echo '  <Directory /var/www/html/public>'; \
      echo '    AllowOverride All'; \
      echo '    Require all granted'; \
      echo '    DirectoryIndex index.php'; \
      echo '  </Directory>'; \
      echo '</VirtualHost>'; \
    } > /etc/apache2/sites-available/000-default.conf \
 && chmod -R 777 writable

EXPOSE 80
