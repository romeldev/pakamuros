# Usa la imagen base de Nginx
FROM nginx:alpine

# Copiar la configuración de Nginx
# COPY ../nginx/default.conf /etc/nginx/conf.d/default.conf

# Copiar los archivos de la app Vue
# COPY dist/ /usr/share/nginx/html/

# Exponer el puerto 80
EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]