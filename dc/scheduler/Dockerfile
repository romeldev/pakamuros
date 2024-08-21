FROM romeldiaz/ubuntu:20.04-pkm

# Instalar cron
RUN apt-get update && apt-get install -y cron

# Crear directorio para logs de cron
RUN touch /etc/cron.d/root
RUN touch /var/log/cron.log

CMD bash -c "chmod -R 0644 /etc/cron.d && \
             crontab /etc/cron.d/root && \
             cron && tail -f /var/log/cron.log"