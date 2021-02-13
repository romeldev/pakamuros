<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePruebasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('Pruebas', function (Blueprint $table) {
            $table->bigIncrements('IdPrueba');
            $table->integer('Orden')->default(1);
            $table->string('Descripcion');
            $table->string('Metodo')->nullable();
            $table->string('Medida')->nullable();
            $table->boolean('EsPlantilla')->default(false);
            $table->boolean('TieneValorReferencial')->default(false);
            $table->string('TipoValorReferencial')->nullable();
            $table->decimal('MinimoValorReferencial',8,2)->nullable();
            $table->decimal('MaximoValorReferencial',8,2)->nullable();
            $table->string('TipoCampo');
            $table->json('DatosCombo')->nullable();
            $table->string('Resultado')->default('')->nullable();
            $table->unsignedBigInteger('IdExamen')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('Pruebas');
    }
}
