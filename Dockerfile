FROM php:8.1-apache

# mysqli and PDO MySQL drivers used by the app
RUN docker-php-ext-install mysqli pdo pdo_mysql \
    && a2enmod rewrite headers

# Let .htaccess files apply (used to block script execution in uploads/)
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# Don't advertise the PHP version in response headers
RUN printf "expose_php = Off\n" > /usr/local/etc/php/conf.d/security.ini

WORKDIR /var/www/html
COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80
