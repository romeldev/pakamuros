# crear red pakamuros
docker network create pakamuros

# levantar aplicacion
docker compose up -d


# CONFIGURAR BASE DE DATOS

# Entrar a al contenedor
docker exec -it pk.mssql bash
# Conectarse a SQL Server
/opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P "D3v3l0p3r95"
# Restaurar bases de datos
:r /var/opt/mssql/backup/migration.sql

# Un solo comando (no use git bash Alert!!):
docker exec -i pk.mssql /opt/mssql-tools/bin/sqlcmd -S localhost -U sa -P "D3v3l0p3r95" -i /var/opt/mssql/backup/migration.sql


# CONFIGURACION LARAVEL

# Instalar dependencias del proyecto
docker exec -it pk.fpm php -v

docker exec -it pk.fpm composer install
## copiar el driver de sqlserver para java 
docker exec -it pk.fpm cp bin/sqljdbc41.jar vendor/geekcom/phpjasper/bin/jasperstarter/jdbc

docker exec -it pk.fpm php artisan key:generate
docker exec -it pk.fpm php artisan storage:link
docker exec -it pk.fpm php artisan module:migrate Repositorio

# Dar permisos de ejecuaion a los binarios
chmod +x -R bin


# Dar permiso a carpetas
docker exec -it pk.fpm chmod -R 777 storage bootstrap/cache  vendor/geekcom/phpjasper

# no usado!
docker exec -it pk.fpm chmod +x artisan

# Reinicia contenedores
docker compose restart

# consultar estado de supervidor
docker exec -it pk.spv supervisorctl status

# Reniciar sevicios de supervisor
docker exec -it pk.spv supervisorctl restart queuework
docker exec -it pk.spv supervisorctl restart websockets
docker exec -it pk.spv supervisorctl restart watchprinters

# Actualizar cambios en la configuracion de servicios de supervisor
docker exec -it pk.spv supervisorctl reread
docker exec -it pk.spv supervisorctl update
docker exec -it pk.spv supervisorctl restart websockets

