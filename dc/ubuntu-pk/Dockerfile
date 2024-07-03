FROM ubuntu:20.04

ENV DEBIAN_FRONTEND=noninteractive

# Instalar dependecias base
RUN apt-get update && \
    apt-get install -y \
    curl \
    git \
    nano \
    net-tools \
    telnet \
    supervisor \
    cron \
    unixodbc-dev


# Instalar php 7.4
RUN apt-get update && \
    apt-get install -y software-properties-common && \
    add-apt-repository ppa:ondrej/php && \
    apt-get update

RUN apt-get install -y \
    php7.4 \
    php7.4-cli \
    php7.4-json \
    php7.4-common \
    php7.4-zip \
    php7.4-gd \
    php7.4-mbstring \
    php7.4-curl \
    php7.4-xml \
    php7.4-bcmath \
    php7.4-intl \
    php7.4-dev \
    php7.4-fpm

# Instalar Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Instalar driver SQL Server
RUN apt-get install -qq -y curl gnupg && \
    echo "deb [arch=amd64] https://packages.microsoft.com/ubuntu/20.04/prod focal main" > /etc/apt/sources.list.d/mssql.list && \
    curl -sS https://packages.microsoft.com/keys/microsoft.asc | apt-key add - && \
    apt-get update -qq

RUN ACCEPT_EULA=Y apt-get install -y msodbcsql17
RUN ACCEPT_EULA=Y apt-get install -y mssql-tools
RUN echo 'export PATH="$PATH:/opt/mssql-tools/bin"' >> ~/.bashrc
RUN pecl install sqlsrv-5.10.1
RUN pecl install pdo_sqlsrv-5.10.1
RUN echo "extension=pdo_sqlsrv.so" > /etc/php/7.4/mods-available/pdo_sqlsrv.ini
RUN echo "extension=sqlsrv.so" > /etc/php/7.4/mods-available/sqlsrv.ini

RUN phpenmod -v 7.4 sqlsrv pdo_sqlsrv

# Instarl java
RUN apt-get install openjdk-8-jdk -y

# Configura PHP-FPM para que escuche en el puerto 9000
# RUN sed -i 's/listen = \/run\/php\/php7.4-fpm.sock/listen = 9000/' /etc/php/7.4/fpm/pool.d/www.conf

# Crear el directorio /run/php/
RUN mkdir -p /run/php/


# limpiar cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Expon el puerto 9000
EXPOSE 9000

# Inicia PHP-FPM
# CMD ["php-fpm7.4", "-F"]

# Instalar dependencias base y Java
RUN apt-get install -y supervisor 


# Configurar supervisor para manejar php-fpm
RUN mkdir -p /var/log/supervisor
COPY supervisord.conf /etc/supervisor/conf.d/supervisord.conf
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]