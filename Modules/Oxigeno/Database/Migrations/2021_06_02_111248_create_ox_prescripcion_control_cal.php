<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionControlCal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_prescripcion_control_cal', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_atencion');
            $table->unsignedBigInteger('id_empleado');
            $table->unsignedBigInteger('id_prescripcion');
            $table->bigInteger('lote');
            $table->float('cantidad_unidad');
            $table->float('cantidad_total');
            $table->date('fecha_inicial');
            $table->time('hora_inicial');
            $table->date('fecha_final');
            $table->time('hora_final');
            $table->dateTime('fecha_calculo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_prescripcion_control_cal');
    }
}
