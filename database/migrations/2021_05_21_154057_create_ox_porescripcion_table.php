<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPorescripcionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ox_prescripcion', function (Blueprint $table) {
            // Datos generales
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_empleado_apertura');
            $table->unsignedBigInteger('id_empleado_cierre')->nullable();
            $table->unsignedBigInteger('id_paciente');
            $table->bigInteger('lote');
            $table->float('cantidad');
            $table->date('fecha_apertura');
            $table->time('hora_apertura');
            $table->date('fecha_cierre');
            $table->time('hora_cierre');
            $table->string('estado')->default('Abierto');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ox_prescripcion');
    }
}
