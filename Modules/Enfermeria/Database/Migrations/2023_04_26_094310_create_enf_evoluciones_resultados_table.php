<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfEvolucionesResultadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enf_evoluciones_resultados', function (Blueprint $table) {
            $table->id('IdEvolucionResultado');
            $table->foreignId('IdEvolucion')->constrained('enf_evoluciones', 'IdEvolucion');
            $table->foreignId('IdResultado')->constrained('enf_noc_resultados', 'IdResultado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enf_evoluciones_resultados');
    }
}
