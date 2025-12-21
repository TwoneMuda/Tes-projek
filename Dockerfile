FROM richarvey/php-apache-heroku:latest

# Copy semua file projek ke dalam server
COPY . /var/www/app

# Set folder root ke /public (Penting untuk Laravel)
ENV WEBROOT /var/www/app/public
ENV APP_ENV production

# Jalankan instalasi composer
RUN composer install --no-dev --optimize-autoloader

# Jalankan instalasi npm untuk build assets
RUN npm install && npm run build

# Beri izin akses folder storage
RUN chmod -R 777 /var/www/app/storage /var/www/app/bootstrap/cache

EXPOSE 80