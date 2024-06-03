<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRQSeguimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRQSeguimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('IdRiesgo')->primary();
            $table->foreignId('IdTipo')->constrained('CqxRQTipos','IdTipo');
            $table->unsignedBigInteger('IdCuenta');
            $table->unsignedBigInteger('IdPaciente');
            $table->unsignedBigInteger('IdEspecialidad');
            $table->unsignedBigInteger('IdDiagnostico');
            $table->unsignedBigInteger('IdProcedimiento');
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
        Schema::dropIfExists('CqxRQSeguimientos');
    }
}
