# Desplegar contenedores
cp docker-compose.example docker-compose.yml
docker compose up -d

# Instalar dependecias
docker exec -it pkm.fpm composer install

# Configurar proyecto
cp .env.example .env
docker exec -it pkm.fpm php artisan key:generate
docker exec -it pkm.fpm php artisan storage:link
docker exec -it pkm.fpm php artisan config:clear

# dar permisos a carptes
chmod -R 777 storage

# hacer ejecutables los binarios
chmod +x -R bin

# ---- OTROS (SOPORTE) -----
# entrar en un contenedor
docker exec -it pkm.fpm bash

# recompilar contenedores:
docker compose up -d
docker compose down
sudo docker-compose up -d --build