<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefReferenciasCitasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefReferenciasCitas', function (Blueprint $table) {
            $table->id('IdReferenciaCita');
            $table->foreignId('IdReferencia')->constrained('RefReferencias', 'IdReferencia')->onDelete('cascade');
            $table->text('ResumenAnamnesis');
            $table->text('ResumenExamenFisico');
            $table->string('Temperatura');
            $table->string('Peso')->nullable();
            $table->string('Talla')->nullable();
            $table->string('Presion')->nullable();
            $table->string('FrecuenciaCardiaca');
            $table->string('FrecuenciaRespiratoria');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefReferenciasCitas');
    }
}
