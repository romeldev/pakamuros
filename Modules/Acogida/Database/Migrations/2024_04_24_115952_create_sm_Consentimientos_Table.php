<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSmConsentimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sisjaen')->create('sm_Consentimientos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('observaciones');
            $table->integer('estado');
            $table->string('img_huellaPaciente');
            $table->string('img_huellaEmpleado');
            $table->string('img_huellaTestigo');
            $table->date('fecha_registro');
            $table->integer('paciente_id');
            $table->integer('empleado_id');
            $table->unsignedBigInteger('testigo_id'); // Columna para la clave foránea
            $table->foreign('testigo_id')->references('id')->on('sm_Testigos'); // Definición de la clave foránea


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sm_Consentimientos');
    }
}
