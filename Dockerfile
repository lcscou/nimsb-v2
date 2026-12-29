ARG WORDPRESS_IMAGE=wordpress:7.2-php8.5-apache

FROM node:22-alpine AS nimsb-blocks-build
WORKDIR /build
COPY wordpress/wp-content/plugins/nimsb-blocks/package.json wordpress/wp-content/plugins/nimsb-blocks/package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY wordpress/wp-content/plugins/nimsb-blocks/nimsb-blocks.php ./
COPY wordpress/wp-content/plugins/nimsb-blocks/src/ ./src/
RUN npm run build

FROM ${WORDPRESS_IMAGE}

ARG INSTALL_DEV_TOOLS=false
RUN apt-get update && apt-get install -y msmtp \
    gettext-base \
    && if [ "$INSTALL_DEV_TOOLS" = "true" ]; then \
        apt-get install -y vim less unzip git redis-tools; \
    fi \
    && docker-php-ext-install mysqli pdo pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

ARG INSTALL_XDEBUG=false
RUN if [ "$INSTALL_XDEBUG" = "true" ]; then \
    pecl install xdebug && docker-php-ext-enable xdebug; \
    fi

COPY msmtprc /etc/msmtprc
COPY msmtprc.production.template /etc/msmtprc.production.template
COPY docker/wordpress-entrypoint.sh /usr/local/bin/wordpress-entrypoint.sh
RUN chmod 755 /usr/local/bin/wordpress-entrypoint.sh
COPY wordpress/wp-content/themes/unl/ /var/www/html/wp-content/themes/unl/
COPY wordpress/wp-content/themes/nimsb/ /var/www/html/wp-content/themes/nimsb/
COPY wordpress/wp-content/plugins/ /var/www/html/wp-content/plugins/
COPY --from=nimsb-blocks-build /build/build/ /var/www/html/wp-content/plugins/nimsb-blocks/build/

ENTRYPOINT ["wordpress-entrypoint.sh"]
CMD ["apache2-foreground"]
