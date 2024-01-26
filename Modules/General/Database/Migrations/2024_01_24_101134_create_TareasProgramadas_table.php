<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTareasProgramadasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TareasProgramadas', function (Blueprint $table) {
            $table->id('IdTareaProgramada');
            $table->string('Class');
            $table->unsignedTinyInteger('DiaEjecucion')->nullable();
            $table->string('TiempoEjecucion');
            $table->longText('Output')->nullable();
            $table->dateTime('UltimaEjecucion')->nullable();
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
        Schema::dropIfExists('TareasProgramadas');
    }
}
