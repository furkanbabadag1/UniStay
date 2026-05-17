FROM php:8.3-apache

# Install PHP extensions for MySQL (PDO)
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set the document root to /var/www/html
WORKDIR /var/www/html

# Copy project files into the container
COPY . .

# Apache runs on port 80 by default
EXPOSE 80
