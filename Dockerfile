FROM php:8.4-apache-bookworm
RUN docker-php-ext-install pdo_mysql && a2enmod rewrite \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf 'upload_max_filesize=3M\npost_max_size=4M\nexpose_php=Off\n' > "$PHP_INI_DIR/conf.d/site.ini"
WORKDIR /var/www/site
COPY app/ app/
COPY comman/header.php comman/footer.php comman/
COPY admin/*.php admin/
COPY admin/common/db_connection.php admin/common/
COPY admin/comman/ admin/comman/
COPY *.php ./
COPY public/ /var/www/html/
COPY apache.conf /etc/apache2/conf-enabled/successhr.conf
ENV SUCCESSHR_ROOT=/var/www/site
EXPOSE 80
