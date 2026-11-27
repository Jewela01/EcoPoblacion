FROM php:8.3-apache

# Install MySQLi extension for PHP database connectivity
RUN docker-php-ext-install mysqli

# Set the application directory
WORKDIR /var/www/html

# Copy the application files
COPY . /var/www/html/

# Prepare the uploads directory
RUN mkdir -p /var/www/html/uploads/reports \
    && chown -R www-data:www-data /var/www/html/uploads

# Expose Apache port
EXPOSE 80
