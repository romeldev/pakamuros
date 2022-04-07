<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProcedureAtencionesLaboratorioIdpaciente extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE procedure [dbo].[HGJ_SP_ATENCIONES_LABORATORIO_PORIDPACIENTE](@IdPaciente int) as
BEGIN
	select
	a.IdAtencion,
	CAST(a.Edad as varchar(10)) + ' '+ te.Descripcion as Edad,
	CONVERT(varchar, a.FechaIngreso, 103) +' '+CAST(a.HoraIngreso as varchar) as FechaIngreso,
	f.Descripcion as FuenteFinanciamiento,
	COALESCE(CONVERT(varchar, a.FechaEgreso, 103), '') +' '+COALESCE(CAST(a.HoraEgreso as varchar), '') as FechaEgreso,
	s.Nombre+' ('+e.Nombre+')' as Servicio,
	em.ApellidoPaterno+' '+em.ApellidoMaterno+' '+em.Nombres as Medico,
	(select COUNT(*) from OrdenesLaboratorio v where v.id_atencion = a.IdCuentaAtencion) as NroOrdenes,
	ts.Abreviatura as TipoServicio,
	ts.Color as Color
	from
	SIGH.dbo.Atenciones a
	inner join SIGH.dbo.FuentesFinanciamiento f  on a.idFuenteFinanciamiento = f.IdFuenteFinanciamiento
	inner join SIGH.dbo.Servicios s on a.IdServicioIngreso = s.IdServicio
	inner join SIGH.dbo.Especialidades e on s.IdEspecialidad = e.IdEspecialidad
	inner join SIGH.dbo.TiposEdad te on a.IdTipoEdad = te.IdTipoEdad
	inner join SIGH.dbo.Medicos m on a.IdMedicoIngreso = m.IdMedico
	inner join SIGH.dbo.Empleados em on m.IdEmpleado = em.IdEmpleado
	inner join SIGH.dbo.TiposServicio ts on a.IdTipoServicio = ts.IdTipoServicio
	where a.IdPaciente = @IdPaciente
	order by a.FechaIngreso desc;
END;
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE HGJ_SP_ATENCIONES_LABORATORIO_PORIDPACIENTE");
    }
}
