FROM nginx:alpine

# Instalar nano y bash
RUN apt-get update && \
    apt-get install -y nano bash && \
    apt-get clean && \
    rm -rf /var/lib/apt/lists/*

# Establecer bash como el shell por defecto
CMD ["bash"]