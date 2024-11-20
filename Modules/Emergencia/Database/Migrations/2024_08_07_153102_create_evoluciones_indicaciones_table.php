<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvolucionesIndicacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('evoluciones_indicaciones', function (Blueprint $table) {
            $table->id('IdIndicacion');
            $table->foreignId('IdEvolucion')->constrained('evoluciones', 'IdEvolucion')->onDelete('cascade');
            $table->text('Descripcion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('evoluciones_indicaciones');
    }
}
