<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetallesAGinecologicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DetallesAGinecologicos', function (Blueprint $table) {
           $table->id('IdDetalleGinecologico');
            $table->foreignId('IdPacienteAntecedente')->nullable();
             $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoAntecedente')->nullable();
             $table->unsignedBigInteger('Codigo')->nullable();
            $table->foreignId('IdDiagnostico')->nullable();
            $table->string('Descripcion')->nullable();
            $table->string('MedicacionActual')->nullable();
             $table->foreignId('IdNivelImpacto')->nullable();
            $table->string('Documento')->nullable();
            $table->foreignId('IdEstado')->nullable();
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
        Schema::dropIfExists('DetallesAGinecologicos');
    }
}
