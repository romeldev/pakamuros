<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdenesOperatoriasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CQX_OrdenesOperatorias', function (Blueprint $table) {
            $table->bigIncrements('IdOrdenOperatoria');
            $table->bigInteger('IdPaciente');
            $table->bigInteger('IdMedico');
            $table->bigInteger('IdGravedad');
            $table->bigInteger('IdDiagnostico');
            $table->bigInteger('IdServicio');
            $table->boolean('Admitido')->default(false);
            $table->date('FechaEstimadaQX');
            $table->text('Observacion')->nullable();
            $table->string('NroOrdenOperatoria',20);
            $table->boolean('EstadoReg')->default(true);
            $table->bigInteger('IdUsuario');
            $table->dateTime('FechaReg');
            $table->dateTime('FechaEdi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CQX_OrdenesOperatorias');
    }
}
