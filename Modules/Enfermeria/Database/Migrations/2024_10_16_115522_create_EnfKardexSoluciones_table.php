<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnfKardexSolucionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('EnfKardexSoluciones', function (Blueprint $table) {
            $table->id('IdSolucion');
            $table->unsignedBigInteger('IdSeguimiento');
            $table->string('Solucion');
            $table->unsignedBigInteger('IdViaAdministracion');
            $table->unsignedBigInteger('IdDosisRecetada');
            $table->unsignedBigInteger('IdFrecuencia');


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
        Schema::dropIfExists('EnfKardexSoluciones');
    }
}
