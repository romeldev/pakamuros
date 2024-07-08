FROM romeldiaz/ubuntu:20.04-pkm

# Instalar Supervisor
RUN apt-get update && apt-get install -y supervisor

# Crear directorios necesarios para Supervisor
RUN mkdir -p /var/log/supervisor

# Configura el comando CMD para iniciar Supervisor
CMD ["supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]