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
            $table->unsignedBigInteger('IdProducto');
            $table->unsignedBigInteger('IdViaAdministracion');
            $table->unsignedBigInteger('IdFrecuencia');
            $table->longText('Observaciones')->nullable();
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
