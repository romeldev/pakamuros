<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreguntaVFsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bs_preguntas_vf', function (Blueprint $table) {
            $table->id();
            $table->integer('ordenPregunta');
            $table->String('pregunta',250)->unique();
            $table->boolean('tieneRePregunta');
            $table->integer('nCamposResRepregunta');
            $table->string('rePregunta',200);
            $table->bigInteger('utilizacatagolo_id');


            $table->timestamps();

            $table->foreign('utilizacatagolo_id')->references('id')->on('bs_utiliza_catalogos') ;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bs_preguntas_vf');
    }
}
