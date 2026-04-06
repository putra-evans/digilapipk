FROM node:18.18.2-alpine AS build-assets
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

FROM php:8.2-fpm-alpine AS build-stage


# Use the default production configuration
# RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY --from=build-assets /app/public/build /var/www/public/build


COPY deploy/php/php.ini /usr/local/etc/php/php.ini
COPY deploy/php/php-fpm.conf  /usr/local/etc/php-fpm.conf
COPY deploy/php/php-fpm.d/www.conf  /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/

LABEL maintainer="Restio Afrinza"

RUN apk --no-cache add \
    tzdata \
    busybox-suid \
    nginx \
    build-base \
    libpng-dev \
    libjpeg-turbo-dev \
    libzip-dev \
    unzip \
    git \
    curl \
    oniguruma-dev \
    libxml2-dev \
    freetype-dev \
    libpq-dev \
    nano

# Atur zona waktu ke Jakarta ygy
ENV TZ=Asia/Jakarta

# Copy timezone data dan set localtime ygy
RUN cp /usr/share/zoneinfo/$TZ /etc/localtime && echo "$TZ" > /etc/timezone

# Jalankan perintah date untuk memastikan waktu sudah diatur ygy
RUN date

# Copy crontab file ke container
COPY deploy/cronjob/crontab.txt /etc/crontabs/root

# pastikan cron di eksekusi
RUN chmod 0644 /etc/crontabs/root

# create log file ygy
RUN touch /var/log/cron-test.log && chmod 0644 /var/log/cron-test.log


# Install extensions
RUN docker-php-ext-install pdo pdo_pgsql pgsql mbstring zip exif pcntl
RUN docker-php-ext-configure pgsql -with-pgsql=/usr/local/pgsql
RUN docker-php-ext-configure gd --with-jpeg=/usr/include/ --with-freetype=/usr/include/
RUN docker-php-ext-install gd
# RUN pecl install -o -f redis &&  rm -rf /tmp/pear && docker-php-ext-enable redis
# Install composer
# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

#pindah config nginx ke dalam image alpine php fpm
COPY deploy/alpine/nginx/ /etc/nginx/
RUN nginx -t

# Buat direktori untuk PID file Nginx
RUN mkdir -p /run/nginx

# Copy project ke dalam container
COPY . /var/www/

RUN cat .env

# Copy directory project permission ke container
COPY --chown=www-data:www-data . /var/www/
RUN chown -R www-data:www-data /var/www

# Install dependency
RUN composer install

RUN chmod -R 777 /var/www/storage/
RUN php artisan key:generate

# Expose port 9000
EXPOSE 80

# Script untuk memulai PHP-FPM dan Nginx serta cron
CMD ["sh", "-c","php-fpm -D & crond -f & nginx -g 'daemon off;'"]

# # Ganti user ke www-data
# USER www-data

