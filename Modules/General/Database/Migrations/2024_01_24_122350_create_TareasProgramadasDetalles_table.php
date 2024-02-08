<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTareasProgramadasDetallesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('TareasProgramadasDetalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('IdTareaProgramada');
            $table->longText('Output')->nullable();
            $table->foreign('IdTareaProgramada')->references('IdTareaProgramada')->on('TareasProgramadas');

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
        Schema::dropIfExists('TareasProgramadasDetalles');
    }
}
