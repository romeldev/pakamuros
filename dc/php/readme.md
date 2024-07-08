# construir imagen
docker build -t romeldiaz/fpm:7.4-pkm .

# subir imagen al repositorio
docker login

docker push romeldiaz/fpm:7.4-pkm