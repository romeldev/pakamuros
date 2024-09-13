FROM ubuntu:20.04

# Configura el frontend de apt-get en modo no interactivo
ENV DEBIAN_FRONTEND=noninteractive

# Actualiza los repositorios e instala las dependencias necesarias
RUN apt-get update && apt-get install -y \
    software-properties-common \
    curl \
    git \
    zip \
    unzip \
    nano \
    net-tools \
    unixodbc-dev

# Agregar repositorio de php (versiones anteriores)
RUN add-apt-repository ppa:ondrej/php

# Instalar extensiones de PHP
RUN apt-get install -y \
    php7.4 \
    php7.4-fpm \
    php7.4-cli \
    php7.4-json \
    php7.4-common \
    php7.4-zip \
    php7.4-gd \
    php7.4-mbstring \
    php7.4-curl \
    php7.4-xml \
    php7.4-bcmath \
    php7.4-dev \
    php7.4-intl

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


RUN apt-get install -qq -y curl gnupg && \
    echo "deb [arch=amd64] https://packages.microsoft.com/ubuntu/20.04/prod focal main" > /etc/apt/sources.list.d/mssql.list && \
    curl -sS https://packages.microsoft.com/keys/microsoft.asc | apt-key add - && \
    apt-get update -qq

RUN ACCEPT_EULA=Y apt-get install -y msodbcsql17 mssql-tools
RUN echo 'export PATH="$PATH:/opt/mssql-tools/bin"' >> ~/.bashrc

RUN pecl install sqlsrv-5.10.1 pdo_sqlsrv-5.10.1

RUN echo "extension=pdo_sqlsrv.so" > /etc/php/7.4/mods-available/pdo_sqlsrv.ini && \
            echo "extension=sqlsrv.so" > /etc/php/7.4/mods-available/sqlsrv.ini

RUN phpenmod -v 7.4 sqlsrv pdo_sqlsrv


# Modifica el archivo de configuración de PHP-FPM para que escuche en el puerto 9000
RUN sed -i 's|^listen =.*|listen = 0.0.0.0:9000|' /etc/php/7.4/fpm/pool.d/www.conf

# Crea el directorio para el socket de PHP-FPM
RUN mkdir -p /run/php/

# Exponer el puerto 9000 para PHP-FPM
# EXPOSE 9000

# instalar java
RUN apt-get install openjdk-8-jdk -y

# Configura el comando CMD para mantener el contenedor en ejecución
# CMD ["php-fpm7.4", "--nodaemonize"]

# Instalar nano y bash
RUN apt-get update && \
    apt-get install -y nano bash && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*


# Instalar la extensión dbase desde PECL
RUN pecl install dbase

# Activar la extensión dbase
RUN echo "extension=dbase.so" > /etc/php/7.4/mods-available/dbase.ini && \
    phpenmod -v 7.4 dbase

# Establecer bash como el shell por defecto
CMD ["bash"]