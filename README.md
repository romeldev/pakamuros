# Config auto update

## INGRESE AL CONTENEDOR
```bash
docker exec -it <container_id> bash
```

## una vez dentro, genere una nueva clave SSH y permita la confirmacion para el host
```bash
ssh-keygen -t rsa -q -P "" -f ssh/id_rsa
ssh-keyscan -H gitlab.com >> ssh/known_hosts
```

## copie la clave recien creada y peguela en sus keys de gitlab
```bash
cat ssh/id_rsa.pub
```
