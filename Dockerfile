FROM php:8.3-apache
RUN a2enmod rewrite headers \
 && sed -ri 's#AllowOverride None#AllowOverride All#' /etc/apache2/apache2.conf
COPY public_html/ /var/www/html/
RUN mkdir -p /var/www/html/data && chown -R www-data:www-data /var/www/html/data
# Render sets PORT (default 10000); Apache must listen on it.
CMD ["sh", "-c", "sed -ri \"s/Listen 80/Listen ${PORT:-10000}/\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT:-10000}>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
