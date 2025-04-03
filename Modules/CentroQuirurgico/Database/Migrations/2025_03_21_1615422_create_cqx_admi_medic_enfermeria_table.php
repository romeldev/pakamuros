<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxAdmiMedicEnfermeriaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cqx_AdmiMedicEnfermeria', function (Blueprint $table) {
            $table->id('IdMedicamentoEnfermeria');
            $table->foreignId('IdProgramacion');
            $table->foreignId('IdReceta');
            $table->foreignId('IdInstrumentoEnfermeria')->nullable();
            $table->Integer('CantidadUsada')->nullable();
            $table->string('Observaciones'); 
            $table->dateTime('FechaCreacion')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cqx_AdmiMedicEnfermeria');
    }
}
