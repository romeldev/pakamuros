# Migrar una migracion especifica
php artisan migrate --path="RUTA_RELATIVA_PROYECTO "

php artisan migrate --path=""

# Ejecutar un seeder de modulo
php artisan module:seed class=DietaConsistenciaTableSeeder Emergencia


print resource 
dd($data->jsonSerialize());


# Ejecutar el worker queue
php artisan queue:work --queue=EnviarPaquete,ConsultarPaquete

# Reintenatar trabajos fallidos
php artisan queue:retry

# Reniciar colas en despliegue
php artisan queue:restart

# Consultar paquetes fua
php artisan sis:consultar-paquetes

# Ejecutar el schedule para que consulta los paquetes
php artisan schedule:run


# Porgramar tarea en windows para  consultar paquetes cada 2 minutos
schtasks /create /sc minute /mo 1 /tn "ConsultarPaquetes" /tr "C:\laragon\www\sgh\consultar_paquetes.bat - Acceso directo" /ru SYSTEM
schtasks /create /sc minute /mo 1 /tn "ConsultarPaquetes" /tr "C:\laragon\www\sgh\consultar_paquetes.bat"

# Verifica que la tarea se haya creado correctamente ejecutando el siguiente comando
schtasks /query /tn "ConsultarPaquetes"
schtasks /query /tn "ScheduleSgh"

# Eliminar tarea programada
schtasks /delete /tn "ConsultarPaquetes" /f
schtasks /delete /tn "ScheduleSgh" /f


# Programar tareas en windows 
schtasks /create /sc minute /mo 1 /tn "ConsultarPaquetes" /tr "C:\laragon\bin\php\php-7.4.19-Win32-vc15-x64\php.exe C:\laragon\www\sgh\artisan sis:consultar-paquetes" /ru SYSTEM /rl HIGHEST /f

schtasks /create /sc minute /mo 1 /tn "ScheduleSgh" /tr "C:\laragon\bin\php\php-7.4.19-Win32-vc15-x64\php.exe C:\laragon\www\sgh\artisan schedule:run" /ru SYSTEM /rl HIGHEST /f

