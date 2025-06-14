FROM rodira/fpm-java-mssql

# Instala supervisord
RUN apt-get update && apt-get install -y --no-install-recommends supervisor \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Crear directorios necesarios para Supervisor
RUN mkdir -p /var/log/supervisor

# Entry point para supervisord
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/supervisord.conf"]
