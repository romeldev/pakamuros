<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetallesAFamiliaresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DetallesAFamiliares', function (Blueprint $table) {
            $table->id('IdDetalleFamiliar');
            $table->foreignId('IdPacienteAntecedente')->nullable();
             $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoAntecedente')->nullable();
            $table->foreignId('IdTipoFamiliar')->nullable();
             $table->unsignedBigInteger('Codigo')->nullable();
            $table->foreignId('IdDiagnostico')->nullable();
            $table->string('Descripcion')->nullable();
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
        Schema::dropIfExists('DetallesAFamiliares');
    }
}
