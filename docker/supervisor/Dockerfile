# Utilizamos la imagen especificada en el Docker Compose
FROM rash07/php7.4-supervisor

# Creamos el directorio de trabajo y copiamos los archivos necesarios
WORKDIR /var/www/html/pakamuros

RUN         apt-get update -qq && \
            apt-get install -qq -y curl gnupg && \
            echo "deb [arch=amd64] https://packages.microsoft.com/ubuntu/20.04/prod focal main" > /etc/apt/sources.list.d/mssql.list && \
            curl -sS https://packages.microsoft.com/keys/microsoft.asc | apt-key add - && \
            apt-get update -qq

RUN ACCEPT_EULA=Y apt-get install -y msodbcsql17
RUN ACCEPT_EULA=Y apt-get install -y mssql-tools
RUN echo 'export PATH="$PATH:/opt/mssql-tools/bin"' >> ~/.bashrc

RUN apt-get install -y unixodbc-dev

RUN pecl install sqlsrv-5.10.1
RUN pecl install pdo_sqlsrv-5.10.1

# RUN echo "extension=pdo_sqlsrv.so" > /usr/local/etc/php/pdo_sqlsrv.ini && \
RUN echo "extension=pdo_sqlsrv.so" > /usr/local/etc/php/conf.d/pdo_sqlsrv.ini && \
            echo "extension=sqlsrv.so" > /usr/local/etc/php/conf.d/sqlsrv.ini

#READ SQLSRV.INI

RUN touch ./etc/supervisor/conf.d/queuework.conf
RUN touch ./etc/supervisor/conf.d/websockets.conf
RUN touch ./etc/supervisor/conf.d/watchprinters.conf


# Comando para iniciar los servicios y mantener el contenedor en ejecución
CMD bash -c "service supervisor start && \
            supervisorctl stop all && \
            supervisorctl reread && \
            supervisorctl update && \
            supervisorctl start all && \
            service cron restart && \
            tail -f /dev/null"
# CMD bash -c "chmod 644 /etc/cron.d/supervisor && \
#              /etc/init.d/cron restart && \
#              service supervisor start && \
#              supervisorctl stop all && \
#              supervisorctl reread && \
#              supervisorctl update && \
#              supervisorctl start all && \
#              tail -f /dev/null"
