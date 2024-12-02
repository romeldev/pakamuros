<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoAreaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sigh')->create('TipoArea', function (Blueprint $table) {
            $table->id('IdTipoArea');
            $table->string('Descripcion')->unique(); // Nombre único para el tipo de área
            $table->boolean('Estado')->default(true); // Campo booleano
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
        Schema::connection('sigh')->dropIfExists('TipoArea');
    }
}
