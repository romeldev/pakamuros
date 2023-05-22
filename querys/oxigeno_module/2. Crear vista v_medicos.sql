alter view v_medicos as
select 
m.IdMedico as id,
 m.Colegiatura as colegiatura, 
 e.ApellidoPaterno+' '+e.ApellidoMaterno+' '+e.Nombres as nombres,  
 e.DNI as nro_documento,
 c.cod_col as cod_colegio, 
 c.des_col as des_colegio
from Medicos m 
left join HIS_colegios c on m.idColegioHIS = c.cod_col
left join Empleados e on m.IdEmpleado = e.IdEmpleado