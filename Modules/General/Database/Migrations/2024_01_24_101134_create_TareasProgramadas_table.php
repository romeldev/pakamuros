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
            $table->primary('IdTareaProgramada');
            $table->string('Class')->unique();
            $table->time('TiempoEjecucion');
            $table->longText('Output')->nullable();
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
