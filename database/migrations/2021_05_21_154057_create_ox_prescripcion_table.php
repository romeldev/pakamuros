<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOxPrescripcionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ox_prescripciones', function (Blueprint $table) {
            // Datos generales
            $table->bigIncrements('id');
            $table->unsignedBigInteger('id_empleado_prescribe');
            $table->unsignedBigInteger('id_empleado_apertura');
            $table->unsignedBigInteger('id_empleado_cierre')->nullable();
            $table->unsignedBigInteger('id_paciente');
            $table->unsignedBigInteger('id_atencion');
            $table->bigInteger('lote')->nullable();
            $table->float('cantidad');
            $table->date('fecha_apertura');
            $table->time('hora_apertura');
            $table->date('fecha_cierre')->nullable();
            $table->time('hora_cierre')->nullable();
            $table->string('receta')->nullable();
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
        Schema::dropIfExists('ox_prescripciones');
    }
}
