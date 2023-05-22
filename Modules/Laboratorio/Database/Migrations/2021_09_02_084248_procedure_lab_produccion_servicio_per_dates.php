<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ProcedureLabProduccionServicioPerDates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::connection('sqlsrv')->statement("
        CREATE PROCEDURE lab_produccion_servicio_per_dates
        (@d_start date,@d_end date)
        AS
        BEGIN
        select ts.Descripcion AS tipo_servicio, s.Nombre AS servicio, e.Descripcion AS examen, COUNT(e.Descripcion) AS cant
       from [OrdenesLaboratorio] as [ol] inner join [Examenes] as [e] on [ol].[IdOrdenLaboratorio] = [e].[IdOrdenLaboratorio]
        inner join SIGH.dbo.Servicios AS s on [ol].[IdServicio] = s.IdServicio
        inner join SIGH.dbo.TiposServicio AS ts on s.IdTipoServicio = ts.IdTipoServicio
        where CONVERT(date, ol.FechaCreacion) between @d_start and @d_end
        and [ol].[Estado] != 'Ingresado' and [e].[examen_id] is null and [e].[examen_id]
        is null group by ts.Descripcion, s.Nombre, e.Descripcion
        END
        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP PROCEDURE lab_produccion_servicio_per_dates");
    }
}
