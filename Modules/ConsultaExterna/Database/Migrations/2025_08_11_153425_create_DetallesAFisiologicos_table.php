<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDetallesAFisiologicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DetallesAFisiologicos', function (Blueprint $table) {
            $table->id('IdDetalleFisiologico');
            $table->foreignId('IdPacienteAntecedente')->nullable();
            $table->foreignId('IdPaciente')->nullable();
            $table->foreignId('IdAtencion')->nullable();
            $table->foreignId('IdEmpleado')->nullable();
            $table->foreignId('IdTipoAntecedente')->nullable();
            $table->unsignedBigInteger('Codigo')->nullable();
            $table->string('Menarquia')->nullable();
            $table->string('RegimenCatamenial')->nullable();
            $table->string('Dismenorrea')->nullable();
            $table->string('Dispareunia')->nullable();
            $table->string('Colporragia')->nullable();
            $table->string('PrimerRelacionSexual')->nullable();
            $table->string('ParejasSexuales')->nullable();
            $table->string('UltimaRelacionSexual')->nullable();
            $table->string('MetodosAnticonceptivos')->nullable();
            $table->string('VacunaAntitetanica')->nullable();
            $table->string('ResultadoPapanicolau')->nullable();
            $table->string('NAtencionPreNatal')->nullable();
            $table->string('EstablecimientoAtencionPreNatal')->nullable();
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
        Schema::dropIfExists('DetallesAFisiologicos');
    }
}
