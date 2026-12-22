FROM php:8.3-apache

RUN docker-php-ext-install pdo pdo_mysql
RUN a2enmod rewrite

# Servir le dossier web/ au lieu de la racine
ENV APACHE_DOCUMENT_ROOT=/var/www/html/web
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf /etc/apache2/conf-available/*.conf

# controleurFrontal.php comme page d'accueil
RUN echo "DirectoryIndex controleurFrontal.php index.php" > /etc/apache2/conf-available/front.conf \
    && a2enconf front

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Alias pour ../ressources (APRES le sed, sinon le chemin est modifié)
RUN printf 'Alias /ressources /var/www/html/ressources\n<Directory /var/www/html/ressources>\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/ressources.conf \
    && a2enconf ressources