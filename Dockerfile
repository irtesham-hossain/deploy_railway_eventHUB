# EventHub on Railway (or any Docker host): PHP 8.3 + Apache
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
 && a2enmod headers \
 && echo "date.timezone=Asia/Dhaka" > /usr/local/etc/php/conf.d/timezone.ini \
 && echo "expose_php=Off" > /usr/local/etc/php/conf.d/security.ini

WORKDIR /var/www/html
COPY . /var/www/html/
RUN rm -f config/config.local.php \
 && chown -R www-data:www-data /var/www/html \
 && chmod +x docker/start.sh

# Railway sets PORT; start.sh makes Apache listen on it
ENV PORT=8080
EXPOSE 8080
CMD ["docker/start.sh"]
