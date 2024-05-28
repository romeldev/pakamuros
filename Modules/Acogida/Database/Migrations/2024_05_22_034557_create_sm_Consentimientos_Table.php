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
        Schema::create('sm_Consentimientos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('observaciones')->nullable();
            $table->integer('estado')->nullable();
            $table->string('img_huellaPaciente')->nullable();
            $table->string('img_huellaEmpleado')->nullable();
            $table->string('img_huellaTestigo')->nullable();
            $table->date('fecha_registro')->nullable();
            $table->string('NombresAcompanante')->nullable();  
            $table->string('idCuentaAtencion')->nullable();  
            $table->integer('paciente_id')->nullable();
            $table->integer('empleado_id')->nullable();
            $table->string('testigo_id')->nullable();
            $table->integer('IdTipoAcompanante')->nullable();
            // $table->unsignedBigInteger('testigo_id')->nullable();
            // $table->foreign('testigo_id')->references('id')->on('sm_Testigos');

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

