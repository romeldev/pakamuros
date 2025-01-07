# consultar tarjetas de red
ip a

# consultar una interfaz de red de docker
ip a show docker0

# cambiar ip del docker0

sudo systemctl stop docker

sudo nano /etc/docker/daemon.json
{
  "bip": "172.18.0.1/16"
}

sudo systemctl start docker
sudo systemctl restart docker

# eliminar una red Docker
docker network ls
docker network inspect pkm
docker network rm pkm

# crear red pkm manualmente
docker network create --subnet=172.19.0.0/16 --gateway=172.19.0.1 pkm

# configurar network manualmente
networks:
    pkm:
        external: true