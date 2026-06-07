FROM php:8.2-apache

# Enable Apache mod_rewrite for nice URLs if needed
RUN a2enmod rewrite

# Install required system dependencies for MongoDB and Redis extensions
RUN apt-get update && apt-get install -y \
    libssl-dev \
    libcurl4-openssl-dev \
    pkg-config \
    && rm -rf /var/lib/apt/lists/*

# Install native PHP MySQL extension
RUN docker-php-ext-install pdo pdo_mysql

# Install Redis and MongoDB native PHP extensions
RUN pecl install redis mongodb \
    && docker-php-ext-enable redis mongodb

# Copy the entire project to the Apache root directory
COPY . /var/www/html/

# Ensure proper permissions
RUN chown -R www-data:www-data /var/www/html/

# Expose default HTTP port
EXPOSE 80
