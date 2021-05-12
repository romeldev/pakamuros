<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcedureProducctionPorAreaDia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("
        CREATE procedure [dbo].[ProduccionLaboratorioPorIdAreaYFecha]
        (@IdArea int ,
        @PFecha DATE)
        as
        select Descripcion, Estado,
        DAY(@PFecha) AS Dia,
        (select count(e.FechaCreacion) from Examenes e where Descripcion = EP.Descripcion
        and CAST(e.FechaCreacion as date) =  @PFecha) as Diario,
        (select count(e.FechaCreacion) from Examenes e where Descripcion = EP.Descripcion
        and MONTH(CAST(e.FechaCreacion as date)) =  MONTH(@PFecha)) as Mensual
        FROM ExamenPlantillas EP
        LEFT JOIN plantilla_plantilla PP ON PP.child_id = EP.IdExamenPlantilla
        WHERE EP.IdAreaLaboratorio = @IdArea AND PP.child_id IS NULL
        ORDER BY Descripcion

        ");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ProduccionLaboratorioPorIdAreaYFecha');
    }
}
