<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOdontoIndicesHigieneOralSimplTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('OdontoIndicesHigieneOralSimpl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plantilla_id')->constrained('OdontoPlantillaIndiceHigieneOralSimple');
            $table->foreignId('evaluacion_id')->constrained('OdontoEvaluaciones');
            $table->tinyInteger('resultado')->nullable()->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('OdontoIndicesHigieneOralSimpl');
    }
}
