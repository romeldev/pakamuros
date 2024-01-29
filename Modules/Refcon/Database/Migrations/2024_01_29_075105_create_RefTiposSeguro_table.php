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
            $table->string('IdTipoSeguro');
            $table->string('Descripcion');
            $table->foreignId('IdFinanciador')->constrained('RefFinanciadores', 'IdFinanciador');
            $table->primary('IdTipoSeguro');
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
