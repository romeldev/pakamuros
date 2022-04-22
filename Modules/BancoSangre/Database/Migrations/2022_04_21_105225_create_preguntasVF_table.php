<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreguntasVFTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_preguntasVF', function (Blueprint $table) {
            $table->id();
            $table->integer('ordenPregunta');
            $table->String('pregunta',250)->unique();
            $table->boolean('tieneRePregunta');
            $table->integer('nCamposResRepregunta');
            $table->string('rePregunta',200);
            $table->bigInteger('idbs_utilizaCatalogo');


            $table->timestamps();

            $table->foreign('idbs_utilizaCatalogo')->references('id')->on('bs_utilizaCatalogo') ;     
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_preguntasVF');
    }
}
