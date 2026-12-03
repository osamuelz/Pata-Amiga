FROM php:8.4-apache

# PHP e SQLite, sem Composer ou framework.
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

RUN sed -i 's/Listen 80/Listen 8080/' /etc/apache2/ports.conf \
    && sed -i 's/:80>/:8080>/' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html>\nAllowOverride All\nRequire all granted\n</Directory>\n' > /etc/apache2/conf-available/pata-amiga.conf \
    && a2enconf pata-amiga

WORKDIR /var/www/html
COPY . .
RUN printf 'display_errors=Off\nlog_errors=On\n' > /usr/local/etc/php/conf.d/pata-amiga.ini
ENV PATA_DADOS=/var/data
EXPOSE 8080
CMD ["sh", "hospedagem/iniciar.sh"]
