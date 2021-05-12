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
        (@IdArea int , @PFecha DATE)
        as
          select EP.IdExamenPlantilla,Descripcion, Estado, (select count(e.FechaCreacion)
          from Examenes e
          where Descripcion = EP.Descripcion and CAST(e.FechaCreacion as date) = @PFecha) as Cantidad
          FROM ExamenPlantillas EP
          LEFT JOIN plantilla_plantilla PP ON PP.child_id = EP.IdExamenPlantilla
          WHERE EP.IdAreaLaboratorio = @IdArea AND PP.child_id IS NULL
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
