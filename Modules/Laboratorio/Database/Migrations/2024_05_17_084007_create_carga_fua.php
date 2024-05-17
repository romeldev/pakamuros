<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCargaFua extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CargaFua', function (Blueprint $table) {
            $table->id('IdCargaFua');
            $table->bigInteger('IdExamenPlantilla')->nullable();
            $table->string('IdPrueba')->nullable();
            $table->integer('OrdenFua')->nullable();
            $table->boolean('Estado');            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('CargaFua');
    }
}
