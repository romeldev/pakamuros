<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsPosicionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsPosicion', function (Blueprint $table) {
              $table->id('IdPosicion');
              $table->string('Descripcion')->nullable();
        });
         DB::table('ObsPosicion')->insert([
            ['Descripcion' => 'Inferior'],
            ['Descripcion' => 'Posterior'],
            ['Descripcion' => 'Central'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsPosicion');
    }
}
