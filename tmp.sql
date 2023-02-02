-- Nuevas flujo de migraciones inicial para triaje emergencia

-- ELIMINAR TABLAS PAR NUEVA MIGRACION
drop table em_triaje_diagnosticos
drop table em_triajes
drop table visita_diagnosticos
drop table visitas_medicas
drop table triaje_parametros

-- ELIMINAR EL REGISTRO DE MIGRACIONES
delete from migrations where batch = 67
select * from migrations where batch = 67


php artisan migrate --path="Modules\Emergencia\Database\Migrations\2022_10_24_085923_update_pacientes_table.php"
php artisan migrate --path="Modules\Emergencia\Database\Migrations\2022_10_24_085924_update_servicios_table.php"
php artisan module:migrate Emergencia
