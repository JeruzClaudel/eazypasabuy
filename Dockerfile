# Stage 1: Build Vite Assets
FROM node:20-alpine AS node-builder

WORKDIR /build

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build

# Stage 2: PHP & Apache Production Image
FROM php:8.3-apache

# Set working directory
WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    git \
    unzip \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
    pdo \
    pdo_mysql \
    mbstring \
    bcmath \
    gd \
    zip \
    exif \
    intl \
    pcntl

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY . .

# Copy built Vite assets from node builder
COPY --from=node-builder /build/public/build ./public/build

# Install PHP dependencies using composer.lock
RUN composer install --no-dev --no-interaction --optimize-autoloader

# Set proper permissions
RUN chmod -R 755 storage bootstrap/cache \
    && chmod -R 777 storage bootstrap/cache

# Configure Apache
RUN a2enmod rewrite
RUN a2enmod headers

# Remove default Apache config
RUN rm /etc/apache2/sites-enabled/000-default.conf

# Create Apache VirtualHost configuration
RUN cat > /etc/apache2/sites-enabled/laravel.conf << 'EOF'
<VirtualHost *:80>
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^ index.php [L]
        </IfModule>
    </Directory>

    <Directory /var/www/html/storage/logs>
        Require all denied
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

# Set environment for production
ENV APP_ENV=production
ENV LOG_CHANNEL=stderr

# Support Render's PORT environment variable (default to 8080 if not set)
ENV PORT=8080
RUN sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf

# Health check
HEALTHCHECK --interval=30s --timeout=10s --start-period=5s --retries=3 \
    CMD curl -f http://localhost:${PORT}/ || exit 1

# Expose port (Render will override with PORT env var)
EXPOSE 8080

# Start Apache in foreground
CMD ["apache2ctl", "-D", "FOREGROUND"]
