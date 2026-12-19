FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql && printf 'upload_max_filesize=2M\npost_max_size=10M\ndisplay_errors=Off\n' > /usr/local/etc/php/conf.d/admission.ini
COPY *.php *.css *.js /var/www/html/
RUN (getent group 1000 || groupadd -g 1000 rendersecrets) && usermod -a -G 1000 www-data && rm -f /var/www/html/config.local.php /var/www/html/config.example.php
ENV APP_ENV=production
EXPOSE 80
