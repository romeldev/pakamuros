<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePacientesAntecedentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('PacientesAntecedentes', function (Blueprint $table) {
            $table->id('IdPacienteAntecedente');
            $table->foreignId( 'IdPaciente')->nullable();
            $table->foreignId( 'IdAtencion')->nullable();
            $table->foreignId( 'IdEmpleado')->nullable();
            $table->string('Descripcion')->nullable();
            $table->string('NivelImpacto')->nullable();
            $table->string('Documento')->nullable();
            $table->datetime('FechaCreacion')->nullable();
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
        Schema::dropIfExists('PacientesAntecedentes');
    }
}
