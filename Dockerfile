FROM wordpress:latest

ARG INSTALL_DEV_TOOLS=false
RUN apt-get update && apt-get install -y msmtp \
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
