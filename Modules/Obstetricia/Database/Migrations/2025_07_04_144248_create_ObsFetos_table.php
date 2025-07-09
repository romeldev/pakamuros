<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsFetosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsFetos', function (Blueprint $table) {
            $table->id('IdFeto');
            $table->foreignId( 'IdObjetivo')->nullable();
            $table->string('Descripcion')->nullable();
            $table->string('Spp')->nullable();
            $table->string('Fcf')->nullable();
            $table->datetime('FechaCreacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsFetos');
    }
}
