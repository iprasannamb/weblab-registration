FROM php:8.4-apache

# Production settings: PHP errors go to the log, not to the page
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

# Render sends requests to the port given in PORT
ENV PORT=10000
RUN sed -i 's/80/${PORT}/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

COPY index.html register.php /var/www/html/
COPY css /var/www/html/css
COPY js /var/www/html/js
