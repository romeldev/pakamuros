# construir imagen
docker build -t romeldiaz/ubuntu:20.04-pkm .

# subir imagen al repositorio
docker login

docker push romeldiaz/ubuntu:20.04-pkm

# descargar imagen
docker pull romeldiaz/ubuntu:20.04-pkm