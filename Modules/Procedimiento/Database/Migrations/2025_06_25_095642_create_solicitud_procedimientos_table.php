<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSolicitudProcedimientosTable extends Migration
{

    public function up()
    {
        Schema::create('SolicitudProcedimientos', function (Blueprint $table) {

            $table->id('IdSolicitudProcedimento');
            $table->unsignedInteger('IdAtencion')->index();
            $table->text('DescripcionMotivo')->nullable();
            $table->text('DescripcionProcedimiento')->nullable();
            $table->text('DescripcionResultado')->nullable();
            $table->text('Recomendaciones')->nullable();

        });
    }


    public function down()
    {
        Schema::dropIfExists('SolicitudProcedimientos');
    }
}
