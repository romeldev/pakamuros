FROM  --platform=linux/amd64 ubuntu:20.04

ENV    DEBIAN_FRONTEND=noninteractive

# Instalar Apache y PHP
RUN apt-get update -qq && \
    apt-get install -qq -y apache2 && \
    apt-get install -qq -y libapache2-mod-php7.4

RUN apt-get install openjdk-8-jdk -y

# Instalar dependencias
RUN apt-get update && apt-get install -y \
    software-properties-common \
    git \
    zip \
    unzip \
    && add-apt-repository ppa:ondrej/php \
    && apt-get update \
    && apt-get install -y \
    php7.4

# Instalar extensiones de PHP
RUN apt-get install -y \
    php7.4-cli \
    php7.4-json \
    php7.4-common \
    php7.4-zip \
    php7.4-gd \
    php7.4-mbstring \
    php7.4-curl \
    php7.4-xml \
    php7.4-bcmath \
    php7.4-dev

RUN apt-get install -y \
    php7.4-intl

RUN apt-get install -qq -y curl gnupg && \
            echo "deb [arch=amd64] https://packages.microsoft.com/ubuntu/20.04/prod focal main" > /etc/apt/sources.list.d/mssql.list && \
            curl -sS https://packages.microsoft.com/keys/microsoft.asc | apt-key add - && \
            apt-get update -qq

RUN ACCEPT_EULA=Y apt-get install -y msodbcsql17
RUN ACCEPT_EULA=Y apt-get install -y mssql-tools
RUN echo 'export PATH="$PATH:/opt/mssql-tools/bin"' >> ~/.bashrc

RUN apt-get install -y unixodbc-dev

RUN pecl install sqlsrv-5.10.1
RUN pecl install pdo_sqlsrv-5.10.1

RUN echo "extension=pdo_sqlsrv.so" > /etc/php/7.4/mods-available/pdo_sqlsrv.ini && \
            echo "extension=sqlsrv.so" > /etc/php/7.4/mods-available/sqlsrv.ini

RUN phpenmod -v 7.4 sqlsrv pdo_sqlsrv

# Install Composer
RUN php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');" \
    && php composer-setup.php \
    && php -r "unlink('composer-setup.php');" \
    && mv composer.phar /usr/local/bin/composer

# CONF CRON AND CRONTAB
RUN apt-get update && apt-get -y install cron
RUN touch /etc/cron.d/root
RUN touch /var/log/cron.log

CMD bash -c "chmod -R 0644 /etc/cron.d && \
             crontab /etc/cron.d/root && \
             cron && tail -f /var/log/cron.log"

