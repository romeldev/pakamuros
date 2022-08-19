<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProgracionAsistentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CQX_ProgramacionAsistentes', function (Blueprint $table) {
            $table->bigIncrements('IdProgramacionAsistente');
            $table->bigInteger('IdSolicitudSalaOperaciones');
            $table->bigInteger('IdEmpleado');

            $table->foreign('IdSolicitudSalaOperaciones')->references('IdSolicitudSalaOperaciones')->on('CQX_SolicitudesSalaOperaciones')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CQX_ProgramacionAsistentes');
    }
}
