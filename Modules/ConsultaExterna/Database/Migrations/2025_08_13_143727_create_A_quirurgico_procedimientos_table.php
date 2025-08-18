<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAQuirurgicoProcedimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('A_quirurgico_procedimientos', function (Blueprint $table) {
            $table->id('IdQuirurgicoProcedimiento');
            $table->foreignId('IdDetalleQuirurgico')->nullable();
            $table->foreignId('IdProducto')->nullable();
            $table->foreignId('IdDiagnostico')->nullable();
            $table->string('Tipo')->nullable();
            $table->string('EstablecimientoProcedimiento')->nullable();
            $table->datetime('FechaAntecedente')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('A_quirurgico_procedimientos');
    }
}
