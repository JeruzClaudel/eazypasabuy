
# ==========================================
# STAGE 1: BUILD LARAVEL VITE ASSETS
# ==========================================
FROM node:20-alpine AS node-builder

WORKDIR /build

COPY package*.json ./
RUN npm ci

COPY . .

RUN test -f vite.config.js \
    && test -f resources/css/app.css \
    && test -f resources/js/app.js \
    && npm run build


# ==========================================
# STAGE 2: LARAVEL PHP APACHE
# ==========================================
FROM php:8.3-apache

WORKDIR /var/www/html

# Install required system libraries
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libpq-dev \
    unzip \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
    pdo_mysql \
    pdo_pgsql \
    mbstring \
    bcmath \
    gd \
    zip \
    exif \
    intl \
    pcntl

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy Laravel application
COPY . .

# Copy compiled Vite assets
COPY --from=node-builder /build/public/build ./public/build

# Install Laravel dependencies
RUN composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --optimize-autoloader

# Configure Laravel permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

# Enable Apache modules
RUN a2enmod rewrite headers

# Configure Apache to use Render's runtime PORT
ENV PORT=10000

RUN sed -i 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf

# Configure Apache VirtualHost
RUN cat > /etc/apache2/sites-available/laravel.conf << 'EOF'
<VirtualHost *:${PORT}>
    DocumentRoot /var/www/html/public

    <Directory /var/www/html/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
EOF

RUN a2dissite 000-default.conf \
    && a2ensite laravel.conf

# Production environment
ENV APP_ENV=production
ENV LOG_CHANNEL=stderr

EXPOSE 10000

# Start Apache
CMD ["apache2-foreground"]
