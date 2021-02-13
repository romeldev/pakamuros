<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateExamenPlantillas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ExamenPlantillas', function (Blueprint $table) {
            $table->bigIncrements('IdExamenPlantilla');
            $table->string('Descripcion');
            $table->string('Estado')->default('Activo');
            $table->dateTime('FechaCreacion',0)->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ExamenPlantillas');
    }
}
