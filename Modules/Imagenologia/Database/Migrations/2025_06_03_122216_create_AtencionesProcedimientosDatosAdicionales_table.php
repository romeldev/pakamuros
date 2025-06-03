<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAtencionesProcedimientosDatosAdicionalesTable extends Migration
{

    public function up()
    {
        Schema::create('AtencionesProcedimientosDatosAdicionales', function (Blueprint $table) {
            $table->unsignedInteger('IdAtencion')->primary();
            $table->text('DescripcionMotivo')->nullable();
            $table->text('DescripcionProcedimiento')->nullable();
            $table->text('DescripcionResultado')->nullable();
            $table->text('Recomendaciones')->nullable();
        });
    }


    public function down()
    {
        Schema::dropIfExists('AtencionesProcedimientosDatosAdicionales');
    }
}
