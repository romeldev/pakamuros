<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRefTiposSeguroTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('RefTiposSeguro', function (Blueprint $table) {
            $table->id('IdTipoSeguro');
            $table->string('Descripcion');
            $table->foreignId('IdFinanciador')->constrained('RefFinanciadores', 'IdFinanciador');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('RefTiposSeguro');
    }
}
