<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateObsOrificiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ObsOrificios', function (Blueprint $table) {
              $table->id('IdOrificios');
              $table->string('Descripcion')->nullable();
        });
          DB::table('ObsOrificios')->insert([
            ['Descripcion' => 'Abiertos'],
            ['Descripcion' => 'Cerrados'],
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ObsOrificios');
    }
}
