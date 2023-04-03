ALTER PROCEDURE [dbo].[MedicosFiltrarPorProgramacion1] (
    @idespecialidad int
) AS

if @idespecialidad = 128
or @idespecialidad = 181
or @idespecialidad = 43
OR @idespecialidad = 9
or @idespecialidad = 160
or @idespecialidad = 172
or @idespecialidad = 38
OR @idespecialidad = 30
or @idespecialidad = 181
    SELECT
        DISTINCT dbo.Medicos.IdMedico,
        dbo.Empleados.ApellidoPaterno,
        dbo.Empleados.ApellidoMaterno,
        dbo.Empleados.Nombres,
        dbo.MedicosEspecialidad.IdEspecialidad,
        dbo.Empleados.CodigoPlanilla,
        dbo.Especialidades.Nombre Especialidad
    FROM
        dbo.Medicos
        inner join dbo.Empleados ON dbo.Medicos.IdEmpleado = dbo.Empleados.IdEmpleado
        inner join dbo.MedicosEspecialidad on dbo.MedicosEspecialidad.IdMedico = dbo.Medicos.IdMedico
        inner join dbo.Especialidades on dbo.Especialidades.IdEspecialidad = dbo.MedicosEspecialidad.IdEspecialidad
    wHERE
        dbo.MedicosEspecialidad.IdEspecialidad = @idespecialidad
        and dbo.Empleados.esActivo = 1

else if @idespecialidad <> 188
    and @idespecialidad <> 154
    and @idespecialidad <> 155
    and @idespecialidad <> 140
    and @idespecialidad <> 204
    SELECT
        DISTINCT dbo.Medicos.IdMedico,
        dbo.Empleados.ApellidoPaterno,
        dbo.Empleados.ApellidoMaterno,
        dbo.Empleados.Nombres,
        dbo.ProgramacionMedica.IdEspecialidad,
        dbo.Empleados.CodigoPlanilla,
        dbo.Especialidades.Nombre Especialidad
    FROM
        dbo.Medicos
        left join dbo.ProgramacionMedica ON dbo.Medicos.IdMedico = dbo.ProgramacionMedica.IdMedico
        INNER JOIN dbo.Empleados ON dbo.Medicos.IdEmpleado = dbo.Empleados.IdEmpleado
        inner join dbo.Especialidades ON dbo.ProgramacionMedica.IdEspecialidad = dbo.Especialidades.IdEspecialidad
    wHERE
        convert(varchar(10), Fecha, 103) = CONVERT(varchar(10), getdate(), 103)
        and dbo.ProgramacionMedica.IdEspecialidad = @idespecialidad
        and dbo.Empleados.esActivo = 1
else
    SELECT
        DISTINCT dbo.Medicos.IdMedico,
        dbo.Empleados.ApellidoPaterno,
        dbo.Empleados.ApellidoMaterno,
        dbo.Empleados.Nombres,
        dbo.MedicosEspecialidad.IdEspecialidad,
        dbo.Empleados.CodigoPlanilla,
        dbo.Especialidades.Nombre Especialidad
    FROM
        dbo.Medicos
        inner join dbo.Empleados ON dbo.Medicos.IdEmpleado = dbo.Empleados.IdEmpleado
        inner join dbo.MedicosEspecialidad on dbo.MedicosEspecialidad.IdMedico = dbo.Medicos.IdMedico
        inner join dbo.Especialidades on dbo.Especialidades.IdEspecialidad = dbo.MedicosEspecialidad.IdEspecialidad
    wHERE
        dbo.MedicosEspecialidad.IdEspecialidad = @idespecialidad
        and dbo.Empleados.esActivo = 1