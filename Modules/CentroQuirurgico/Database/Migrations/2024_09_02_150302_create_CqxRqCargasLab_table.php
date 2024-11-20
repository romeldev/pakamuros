<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCqxRqCargasLabTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('CqxRqCargasLab', function (Blueprint $table) {
            $table->id();
            $table->string('Campo');
            $table->foreignId('IdExamenPlantilla')->constrained('ExamenPlantillas', 'IdExamenPlantilla');
            $table->string('CodigoInternoPrueba', 50);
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
        Schema::dropIfExists('CqxRqCargasLab');
    }
}
